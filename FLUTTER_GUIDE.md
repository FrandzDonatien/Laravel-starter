# Guide d'intégration Flutter ↔ Laravel API

## 1. Dépendances Flutter recommandées

Dans `pubspec.yaml` :

```yaml
dependencies:
  dio: ^5.4.0              # HTTP client robuste
  flutter_secure_storage: ^9.0.0  # Stocker le token en sécurité
  device_info_plus: ^9.0.0  # Récupérer le nom du device
```

---

## 2. Stocker le token de façon sécurisée

```dart
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class TokenStorage {
  static const _storage = FlutterSecureStorage();
  static const _key = 'auth_token';

  static Future<void> save(String token) async {
    await _storage.write(key: _key, value: token);
  }

  static Future<String?> get() async {
    return await _storage.read(key: _key);
  }

  static Future<void> delete() async {
    await _storage.delete(key: _key);
  }
}
```

> ⚠️ Ne jamais stocker le token dans `SharedPreferences` — pas sécurisé.

---

## 3. Service API avec Dio

```dart
import 'package:dio/dio.dart';
import 'package:device_info_plus/device_info_plus.dart';

class ApiService {
  static const baseUrl = 'http://192.168.1.XX:8000/api/v1'; // IP locale en dev
  // static const baseUrl = 'https://monapp.com/api/v1';    // prod

  late final Dio _dio;

  ApiService() {
    _dio = Dio(BaseOptions(
      baseUrl: baseUrl,
      connectTimeout: const Duration(seconds: 10),
      receiveTimeout: const Duration(seconds: 10),
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    ));

    // Intercepteur — ajoute le token automatiquement
    _dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) async {
        final token = await TokenStorage.get();
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        return handler.next(options);
      },
      onError: (error, handler) async {
        // Token expiré → déconnecter
        if (error.response?.statusCode == 401) {
          await TokenStorage.delete();
          // Naviguer vers login
        }
        return handler.next(error);
      },
    ));
  }

  // ── Auth ──────────────────────────────────────────────────────

  Future<Map<String, dynamic>> login(String email, String password) async {
    final deviceName = await _getDeviceName();

    final response = await _dio.post('/auth/login', data: {
      'email':       email,
      'password':    password,
      'device_name': deviceName,  // identifie l'appareil
    });

    final token = response.data['data']['token'];
    await TokenStorage.save(token);

    return response.data['data']['user'];
  }

  Future<Map<String, dynamic>> register(
    String name, String email, String password
  ) async {
    final deviceName = await _getDeviceName();

    final response = await _dio.post('/auth/register', data: {
      'name':                  name,
      'email':                 email,
      'password':              password,
      'password_confirmation': password,
      'device_name':           deviceName,
    });

    final token = response.data['data']['token'];
    await TokenStorage.save(token);

    return response.data['data']['user'];
  }

  Future<void> logout() async {
    try {
      await _dio.post('/auth/logout');
    } finally {
      await TokenStorage.delete();
    }
  }

  Future<Map<String, dynamic>> getProfile() async {
    final response = await _dio.get('/auth/me');
    return response.data['data'];
  }

  // ── Helpers ───────────────────────────────────────────────────

  Future<String> _getDeviceName() async {
    final info = DeviceInfoPlugin();
    if (Theme.of(context).platform == TargetPlatform.android) {
      final android = await info.androidInfo;
      return '${android.brand} ${android.model}';
    } else {
      final ios = await info.iosInfo;
      return ios.name;
    }
  }
}
```

---

## 4. Gestion des erreurs

```dart
try {
  final user = await apiService.login(email, password);
  // succès
} on DioException catch (e) {
  if (e.response?.statusCode == 401) {
    // Identifiants incorrects
    showError('Email ou mot de passe incorrect');
  } else if (e.response?.statusCode == 422) {
    // Erreurs de validation
    final errors = e.response?.data['errors'];
    showError(errors.toString());
  } else if (e.response?.statusCode == 429) {
    // Trop de tentatives (rate limiting)
    showError('Trop de tentatives. Réessayez dans 1 minute.');
  } else if (e.type == DioExceptionType.connectionTimeout) {
    showError('Pas de connexion internet');
  } else {
    showError('Erreur inattendue');
  }
}
```

---

## 5. Endpoints disponibles

| Méthode | URL                        | Auth | Description              |
|---------|----------------------------|------|--------------------------|
| POST    | /auth/register             | —    | Inscription              |
| POST    | /auth/login                | —    | Connexion                |
| POST    | /auth/logout               | ✓    | Déconnexion (ce device)  |
| POST    | /auth/logout-all           | ✓    | Déconnexion tous devices |
| GET     | /auth/me                   | ✓    | Profil connecté          |
| POST    | /auth/refresh              | ✓    | Nouveau token            |
| GET     | /auth/devices              | ✓    | Appareils connectés      |
| DELETE  | /auth/devices/{id}         | ✓    | Révoquer un appareil     |

---

## 6. Headers obligatoires pour chaque requête

```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {token}   ← sur les routes protégées
```

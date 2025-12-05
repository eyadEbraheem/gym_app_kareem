# Flutter Integration Guide

This guide will help you integrate the Gym App API with your Flutter application.

## Base Configuration

### 1. API Base URL

```dart
const String baseUrl = 'http://your-domain.com/api';
// For local development: 'http://localhost:8000/api'
// For Laragon: 'http://nasr.test/api'
```

### 2. HTTP Client Setup

Add `http` package to your `pubspec.yaml`:

```yaml
dependencies:
  http: ^1.1.0
  shared_preferences: ^2.2.0
```

### 3. API Service Class

Create an API service class to handle all HTTP requests:

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  static const String baseUrl = 'http://nasr.test/api';
  
  // Get stored token
  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }
  
  // Save token
  Future<void> saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
  }
  
  // Remove token (logout)
  Future<void> removeToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }
  
  // Get headers with authentication
  Future<Map<String, String>> getHeaders({bool includeAuth = true}) async {
    final headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    
    if (includeAuth) {
      final token = await getToken();
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }
    }
    
    return headers;
  }
  
  // Handle API response
  Map<String, dynamic> handleResponse(http.Response response) {
    final data = json.decode(response.body);
    
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return data;
    } else {
      throw Exception(data['message'] ?? 'An error occurred');
    }
  }
}
```

## Authentication

### Register

```dart
Future<Map<String, dynamic>> register({
  required String name,
  required String email,
  required String password,
  required String role, // 'user' or 'coach'
  String? gender,
  // Coach specific fields
  String? bio,
  String? specialization,
  int? experienceYears,
  String? certification,
}) async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders(includeAuth: false);
  
  final body = {
    'name': name,
    'email': email,
    'password': password,
    'password_confirmation': password,
    'role': role,
    if (gender != null) 'gender': gender,
    if (bio != null) 'bio': bio,
    if (specialization != null) 'specialization': specialization,
    if (experienceYears != null) 'experience_years': experienceYears,
    if (certification != null) 'certification': certification,
  };
  
  final response = await http.post(
    Uri.parse('${ApiService.baseUrl}/auth/register'),
    headers: headers,
    body: json.encode(body),
  );
  
  final data = apiService.handleResponse(response);
  
  if (data['status'] == 'success') {
    final token = data['data']['token'];
    await apiService.saveToken(token);
    return data['data'];
  }
  
  throw Exception(data['message'] ?? 'Registration failed');
}
```

### Login

```dart
Future<Map<String, dynamic>> login({
  required String email,
  required String password,
}) async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders(includeAuth: false);
  
  final response = await http.post(
    Uri.parse('${ApiService.baseUrl}/auth/login'),
    headers: headers,
    body: json.encode({
      'email': email,
      'password': password,
    }),
  );
  
  final data = apiService.handleResponse(response);
  
  if (data['status'] == 'success') {
    final token = data['data']['token'];
    await apiService.saveToken(token);
    return data['data'];
  }
  
  throw Exception(data['message'] ?? 'Login failed');
}
```

### Logout

```dart
Future<void> logout() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  await http.post(
    Uri.parse('${ApiService.baseUrl}/auth/logout'),
    headers: headers,
  );
  
  await apiService.removeToken();
}
```

### Get Current User

```dart
Future<Map<String, dynamic>> getCurrentUser() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/auth/me'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

## User Endpoints

### Get Free Workout Plans

```dart
Future<List<dynamic>> getFreeWorkoutPlans() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/user/free-workout-plans'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'] ?? [];
}
```

### Get Free Diet Plans

```dart
Future<List<dynamic>> getFreeDietPlans() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/user/free-diet-plans'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'] ?? [];
}
```

### Get Coaches

```dart
Future<List<dynamic>> getCoaches() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/user/coaches'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'] ?? [];
}
```

### Upgrade to VIP

```dart
Future<Map<String, dynamic>> upgradeToVip({
  required int age,
  required double height,
  required double weight,
  required String goal, // 'lose', 'gain', 'maintain'
  required String activityLevel, // 'sedentary', 'light', 'moderate', 'active', 'very_active'
  String? allergies,
  int? coachId,
}) async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.post(
    Uri.parse('${ApiService.baseUrl}/user/upgrade-to-vip'),
    headers: headers,
    body: json.encode({
      'age': age,
      'height': height,
      'weight': weight,
      'goal': goal,
      'activity_level': activityLevel,
      if (allergies != null) 'allergies': allergies,
      if (coachId != null) 'coach_id': coachId,
    }),
  );
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

### Get Accepted Coach Plan

```dart
Future<Map<String, dynamic>> getAcceptedCoachPlan() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/user/coach-plan'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

## Coach Endpoints

### Get Pending VIP Requests

```dart
Future<List<dynamic>> getPendingVipRequests() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/coach/vip-requests'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'] ?? [];
}
```

### Accept VIP Request

```dart
Future<Map<String, dynamic>> acceptVipRequest({
  required int vipRequestId,
  required Map<String, dynamic> dietPlan,
  required Map<String, dynamic> workoutPlan,
}) async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.post(
    Uri.parse('${ApiService.baseUrl}/coach/vip-requests/$vipRequestId/accept'),
    headers: headers,
    body: json.encode({
      'diet_plan': dietPlan,
      'workout_plan': workoutPlan,
    }),
  );
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

## Forum Endpoints

### Create Post (with image upload)

```dart
Future<Map<String, dynamic>> createPost({
  required String title,
  required String content,
  String? imagePath,
}) async {
  final apiService = ApiService();
  final token = await apiService.getToken();
  
  final request = http.MultipartRequest(
    'POST',
    Uri.parse('${ApiService.baseUrl}/forum/posts'),
  );
  
  request.headers.addAll({
    'Authorization': 'Bearer $token',
    'Accept': 'application/json',
  });
  
  request.fields['title'] = title;
  request.fields['content'] = content;
  
  if (imagePath != null) {
    request.files.add(
      await http.MultipartFile.fromPath('image', imagePath),
    );
  }
  
  final streamedResponse = await request.send();
  final response = await http.Response.fromStream(streamedResponse);
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

### Get Posts

```dart
Future<List<dynamic>> getPosts() async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.get(
    Uri.parse('${ApiService.baseUrl}/forum/posts'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'] ?? [];
}
```

### Toggle Like

```dart
Future<Map<String, dynamic>> toggleLike(int postId) async {
  final apiService = ApiService();
  final headers = await apiService.getHeaders();
  
  final response = await http.post(
    Uri.parse('${ApiService.baseUrl}/forum/posts/$postId/like'),
    headers: headers,
  );
  
  final data = apiService.handleResponse(response);
  return data['data'];
}
```

## Error Handling

Always wrap API calls in try-catch blocks:

```dart
try {
  final result = await login(email: email, password: password);
  // Handle success
} catch (e) {
  // Handle error
  print('Error: $e');
}
```

## Response Format

All API responses follow this format:

```json
{
  "status": "success" | "error",
  "message": "Response message",
  "data": { ... } | [ ... ],
  "errors": { ... } // Only present on error
}
```

## Notes

1. **CORS**: Make sure your Laravel backend allows requests from your Flutter app. Update `config/cors.php` if needed.

2. **Token Storage**: Use `shared_preferences` or `flutter_secure_storage` for token storage.

3. **Image Upload**: Use `http` package's `MultipartRequest` for file uploads.

4. **Error Handling**: Always check the `status` field in the response before accessing `data`.

5. **Network Errors**: Handle network connectivity issues gracefully in your Flutter app.


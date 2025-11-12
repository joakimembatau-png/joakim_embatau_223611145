<?php
$api_contract = [
    [
        "endpoint" => "/api/v1/health",
        "method" => "GET",
        "description" => "Memeriksa status kesehatan server API",
        "request_body" => null,
        "response" => [
            "status" => "healthy",
            "uptime" => "string"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "description" => "Autentikasi user menggunakan email dan password",
        "request_body" => [
            "email" => "string",
            "password" => "string"
        ],
        "response" => [
            "status" => "success",
            "token" => "string"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "description" => "Menampilkan daftar semua user yang terdaftar",
        "request_body" => null,
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "description" => "Menampilkan detail user berdasarkan ID",
        "request_body" => null,
        "response" => [
            "status" => "success",
            "data" => "user object"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "description" => "Menambahkan user baru ke dalam sistem",
        "request_body" => [
            "name" => "string",
            "email" => "string",
            "password" => "string"
        ],
        "response" => [
            "status" => "success",
            "message" => "User created successfully"
        ],
        "status_code" => 201,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "description" => "Memperbarui data user berdasarkan ID",
        "request_body" => [
            "name" => "string",
            "email" => "string",
            "password" => "string (optional)"
        ],
        "response" => [
            "status" => "success",
            "message" => "User updated successfully"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "description" => "Menghapus user berdasarkan ID",
        "request_body" => null,
        "response" => [
            "status" => "success",
            "message" => "User deleted successfully"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "POST",
        "description" => "Mengunggah file ke server",
        "request_body" => [
            "file" => "binary"
        ],
        "response" => [
            "status" => "success",
            "url" => "string (file URL)"
        ],
        "status_code" => 201,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/version/",
        "method" => "GET",
        "description" => "Menampilkan daftar file atau versi upload dari server",
        "request_body" => null,
        "response" => [
            "status" => "success",
            "data" => "array of uploaded files"
        ],
        "status_code" => 200,
        "version" => "v1"
    ]
];

header('Content-Type: application/json');
echo json_encode($api_contract, JSON_PRETTY_PRINT);
?>

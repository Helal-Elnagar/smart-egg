# API Documentation

## Base URL
```
http://base-backend.test/api
```

## Authentication
Most endpoints require Bearer token authentication using Laravel Sanctum.

**Header:**
```
Authorization: Bearer {token}
```

---

## Table of Contents
1. [Authentication](#authentication-endpoints)
2. [User Management](#user-management)
3. [Products](#products)
4. [Categories](#categories)
5. [Cart](#cart)
6. [Orders](#orders)
7. [Coupons](#coupons)
8. [Wallet](#wallet)
9. [Addresses](#addresses)
10. [Content](#content)
11. [Settings](#settings)
12. [Notifications](#notifications)
13. [Admin](#admin)
14. [Delivery](#delivery)

---

## Authentication Endpoints

### Register User
**POST** `/user/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "1234567890",
  "country_code": "+966",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "OTP sent successfully",
  "data": {
    "user_id": 1
  }
}
```

---

### Verify OTP
**POST** `/user/verfiy-otp`

**Request Body:**
```json
{
  "phone": "1234567890",
  "otp": "1234"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Account verified successfully",
  "data": {
    "user": {...},
    "token": "1|abc123..."
  }
}
```

---

### Resend OTP
**POST** `/user/resend-otp`

**Request Body:**
```json
{
  "phone": "1234567890"
}
```

---

### Login
**POST** `/user/login`

**Request Body:**
```json
{
  "phone": "1234567890",
  "password": "password123"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "user": {...},
    "token": "2|xyz789..."
  }
}
```

---

### Logout
**POST** `/user/logout`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### Send Reset Password OTP
**POST** `/user/send-reset-password`

**Request Body:**
```json
{
  "phone": "1234567890"
}
```

---

### Reset Password
**POST** `/user/reset-password`

**Request Body:**
```json
{
  "phone": "1234567890",
  "otp": "1234",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

---

## User Management

### Get Profile
**GET** `/user/profile`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "country_code": "+966",
    "balance": "100.00",
    "is_active": true
  }
}
```

---

### Update Profile
**PUT** `/user/update-profile`
**Auth Required:** Yes

**Request Body:**
```json
{
  "name": "John Updated",
  "email": "john.updated@example.com"
}
```

---

## Products

### List Products
**GET** `/v1/products`
**Auth Required:** Yes

**Query Parameters:**
- `search` - Search by name
- `category_id` - Filter by category
- `min_price` - Minimum price
- `max_price` - Maximum price
- `sort_by` - Sort options: `latest`, `oldest`, `name`, `price_low`, `price_high`, `most_ordered`
- `per_page` - Items per page (default: 12)

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Product Name",
      "description": "Product description",
      "base_price": "100.00",
      "discount_percentage": 10,
      "final_price": "90.00",
      "is_active": true,
      "category": {...},
      "images": [...]
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 50
  }
}
```

---

### Get Product Details
**GET** `/v1/products/{id}`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Product Name",
    "description": "Detailed description",
    "base_price": "100.00",
    "discount_percentage": 10,
    "final_price": "90.00",
    "category": {...},
    "images": [...]
  }
}
```

---

### Create Product
**POST** `/v1/products`
**Auth Required:** Yes (Admin)

**Request Body:**
```json
{
  "name": "New Product",
  "description": "Product description",
  "base_price": 100,
  "discount_percentage": 10,
  "category_id": 1,
  "is_active": true
}
```

---

### Update Product
**PUT/PATCH** `/v1/products/{id}`
**Auth Required:** Yes (Admin)

---

### Delete Product
**DELETE** `/v1/products/{id}`
**Auth Required:** Yes (Admin)

---

## Categories

### List Categories
**GET** `/v1/categories`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Category Name",
      "parent_id": null,
      "is_active": true,
      "children": [...]
    }
  ]
}
```

---

### Get Category with Products
**GET** `/v1/categories/{id}`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Category Name",
    "children": [
      {
        "id": 2,
        "name": "Subcategory",
        "products": [...]
      }
    ]
  }
}
```

---

### Create Category
**POST** `/v1/categories`
**Auth Required:** Yes (Admin)

---

### Update Category
**PUT/PATCH** `/v1/categories/{id}`
**Auth Required:** Yes (Admin)

---

### Delete Category
**DELETE** `/v1/categories/{id}`
**Auth Required:** Yes (Admin)

---

## Cart

### Get Cart
**GET** `/carts`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": 1,
        "product": {...},
        "quantity": 2,
        "price": "100.00",
        "total": "200.00"
      }
    ],
    "subtotal": "200.00",
    "discount": "0.00",
    "total": "200.00"
  }
}
```

---

### Add to Cart
**POST** `/carts`
**Auth Required:** Yes

**Request Body:**
```json
{
  "product_id": 1,
  "quantity": 2
}
```

---

### Update Cart Item
**PUT/PATCH** `/carts/{id}`
**Auth Required:** Yes

**Request Body:**
```json
{
  "quantity": 3
}
```

---

### Remove from Cart
**DELETE** `/carts/{id}`
**Auth Required:** Yes

---

### Apply Coupon
**POST** `/carts/apply-coupon`
**Auth Required:** Yes

**Request Body:**
```json
{
  "code": "DISCOUNT10"
}
```

---

### Remove Coupon
**POST** `/carts/remove-coupon`
**Auth Required:** Yes

---

## Orders

### List Orders (Client)
**GET** `/v1/orders`
**Auth Required:** Yes

**Query Parameters:**
- `status` - Filter by status
- `search` - Search by order number
- `sort_by` - Sort field
- `sort_dir` - Sort direction (asc/desc)

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "order_number": "ORD20231126001",
      "status": "pending",
      "subtotal": "200.00",
      "vat_amount": "30.00",
      "discount": "10.00",
      "total": "220.00",
      "items": [...],
      "created_at": "2023-11-26T10:00:00Z"
    }
  ]
}
```

---

### Get Order Details
**GET** `/v1/orders/{id}`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": 1,
    "order_number": "ORD20231126001",
    "status": "pending",
    "subtotal": "200.00",
    "vat_amount": "30.00",
    "discount": "10.00",
    "total": "220.00",
    "payment_method": {...},
    "address": {...},
    "items": [
      {
        "product": {...},
        "quantity": 2,
        "price": "100.00",
        "total": "200.00"
      }
    ]
  }
}
```

---

### Create Order
**POST** `/v1/orders/create`
**Auth Required:** Yes

**Request Body:**
```json
{
  "address_id": 1,
  "payment_method_id": 1,
  "coupon_id": 1,
  "notes": "Please deliver in the morning",
  "order_items": [
    {
      "product_id": 1,
      "quantity": 2
    }
  ]
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Order created successfully",
  "data": {
    "id": 1,
    "order_number": "ORD20231126001",
    "total": "220.00"
  }
}
```

---

## Delivery Orders

### List Delivery Orders
**GET** `/v1/delivery/orders`
**Auth Required:** Yes (Delivery)

**Query Parameters:**
- `status` - Filter by status
- `search` - Search orders

---

### Get Delivery Order Details
**GET** `/v1/delivery/orders/{id}`
**Auth Required:** Yes (Delivery)

---

### Update Order Status
**PUT** `/v1/delivery/orders/{id}/status`
**Auth Required:** Yes (Delivery)

**Request Body:**
```json
{
  "status": "delivered"
}
```

---

### Switch Accept Orders
**PATCH** `/v1/delivery/switch-order`
**Auth Required:** Yes (Delivery)

---

## Coupons

### List Coupons
**GET** `/v1/coupons`
**Auth Required:** Yes (Admin)

---

### Get Coupon
**GET** `/v1/coupons/{id}`
**Auth Required:** Yes (Admin)

---

### Create Coupon
**POST** `/v1/coupons`
**Auth Required:** Yes (Admin)

**Request Body:**
```json
{
  "code": "DISCOUNT10",
  "type": "percentage",
  "value": 10,
  "min_purchase": 100,
  "max_discount": 50,
  "start_date": "2023-11-26",
  "end_date": "2023-12-31",
  "is_active": true
}
```

---

### Update Coupon
**PUT/PATCH** `/v1/coupons/{id}`
**Auth Required:** Yes (Admin)

---

### Delete Coupon
**DELETE** `/v1/coupons/{id}`
**Auth Required:** Yes (Admin)

---

## Wallet

### Get Balance
**GET** `/wallet/balance`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "balance": "500.00"
  }
}
```

---

### Deposit
**POST** `/wallet/deposit`
**Auth Required:** Yes

**Request Body:**
```json
{
  "amount": 100
}
```

---

### Withdraw
**POST** `/wallet/withdraw`
**Auth Required:** Yes

**Request Body:**
```json
{
  "amount": 50
}
```

---

### Transfer
**POST** `/wallet/transfer`
**Auth Required:** Yes

**Request Body:**
```json
{
  "recipient_id": 2,
  "amount": 25
}
```

---

### List Transactions
**GET** `/wallet/transactions`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "type": "deposit",
      "amount": "100.00",
      "status": "completed",
      "created_at": "2023-11-26T10:00:00Z"
    }
  ]
}
```

---

### Get Transaction
**GET** `/wallet/transactions/{id}`
**Auth Required:** Yes

---

## Addresses

### List Addresses
**GET** `/user/addresses`
**Auth Required:** Yes

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Home",
      "address": "123 Main St",
      "city": {...},
      "district": {...},
      "is_default": true
    }
  ]
}
```

---

### Get Address
**GET** `/user/addresses/{id}`
**Auth Required:** Yes

---

### Create Address
**POST** `/user/addresses`
**Auth Required:** Yes

**Request Body:**
```json
{
  "title": "Home",
  "address": "123 Main St",
  "city_id": 1,
  "district_id": 1,
  "is_default": true
}
```

---

### Update Address
**PUT/PATCH** `/user/addresses/{id}`
**Auth Required:** Yes

---

### Delete Address
**DELETE** `/user/addresses/{id}`
**Auth Required:** Yes

---

## Content

### List Banners
**GET** `/content/banners`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Banner Title",
      "image_url": "https://...",
      "link": "https://...",
      "is_active": true
    }
  ]
}
```

---

### List FAQs
**GET** `/content/faqs`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "question": "How to order?",
      "answer": "Follow these steps...",
      "sort_order": 1
    }
  ]
}
```

---

### List Pages
**GET** `/content/pages`

---

### Get Page by Slug
**GET** `/content/pages/{slug}`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "id": 1,
    "slug": "about",
    "title": "About Us",
    "content": "We are..."
  }
}
```

---

## Settings

### Get Cities
**GET** `/cities`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Riyadh"
    }
  ]
}
```

---

### Get Regions
**GET** `/region`

---

### Get Districts
**GET** `/district`

---

### Get Settings
**GET** `/settings/{key}`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "key": "app_name",
    "value": "My App"
  }
}
```

---

### Get Banners
**GET** `/banners`

---

### Contact Us
**POST** `/contact-us`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "subject": "Inquiry",
  "message": "I have a question..."
}
```

---

## Notifications

### List Notifications
**GET** `/notifications`
**Auth Required:** Optional

**Response:** `200 OK`
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "type": "order_status",
      "data": {...},
      "read_at": null,
      "created_at": "2023-11-26T10:00:00Z"
    }
  ]
}
```

---

### Mark All as Read
**GET** `/notifications/mark-as-read`
**Auth Required:** Optional

---

### Mark Notification as Read
**GET** `/notitications/read/{id}`
**Auth Required:** Optional

---

### Delete Notification
**DELETE** `/notification/{id}`
**Auth Required:** Optional

---

### Delete All Notifications
**DELETE** `/notifications`
**Auth Required:** Optional

---

### Register Device Token
**POST** `/device-tokens`

**Request Body:**
```json
{
  "token": "fcm_token_here",
  "platform": "android"
}
```

---

## Admin

### List Admins
**GET** `/v1/admins`
**Auth Required:** Yes (Admin)

---

### Get Admin
**GET** `/v1/admins/{id}`
**Auth Required:** Yes (Admin)

---

### Create Admin
**POST** `/v1/admins`
**Auth Required:** Yes (Admin)

**Request Body:**
```json
{
  "name": "Admin Name",
  "email": "admin@example.com",
  "password": "password123",
  "roles": [1, 2]
}
```

---

### Update Admin
**PUT/PATCH** `/v1/admins/{id}`
**Auth Required:** Yes (Admin)

---

### Delete Admin
**DELETE** `/v1/admins/{id}`
**Auth Required:** Yes (Admin)

---

## Delivery Management

### List Deliveries
**GET** `/v1/deliveries`
**Auth Required:** Yes (Admin)

---

### Get Delivery
**GET** `/v1/deliveries/{id}`
**Auth Required:** Yes (Admin)

---

### Create Delivery
**POST** `/v1/deliveries`
**Auth Required:** Yes (Admin)

---

### Update Delivery
**PUT/PATCH** `/v1/deliveries/{id}`
**Auth Required:** Yes (Admin)

---

### Delete Delivery
**DELETE** `/v1/deliveries/{id}`
**Auth Required:** Yes (Admin)

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "This action is unauthorized."
}
```

### 404 Not Found
```json
{
  "message": "Resource not found."
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Error message"
    ]
  }
}
```

### 500 Server Error
```json
{
  "message": "Server Error",
  "error": "Error details"
}
```

---

## Status Codes

- `200` - OK
- `201` - Created
- `204` - No Content
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Unprocessable Entity
- `500` - Internal Server Error

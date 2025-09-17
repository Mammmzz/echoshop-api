# EcoShop API Documentation

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication
EcoShop API menggunakan Laravel Sanctum untuk autentikasi. Setelah login, gunakan Bearer Token untuk endpoint yang memerlukan autentikasi.

## Test Accounts

### Admin Account
- Email: `admin@ecoshop.com`
- Password: `password123`
- Role: `admin`

### Regular User Accounts
- Email: `john@example.com`, Password: `password123`
- Email: `jane@example.com`, Password: `password123`
- Email: `bob@example.com`, Password: `password123`

## API Endpoints

### 1. Authentication Endpoints

#### Register User
```http
POST /api/v1/register
Content-Type: application/json

{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "user"
}
```

#### Login
```http
POST /api/v1/login
Content-Type: application/json

{
    "email": "admin@ecoshop.com",
    "password": "password123"
}
```
**Response akan berisi `access_token` yang digunakan untuk autentikasi**

#### Logout
```http
POST /api/v1/logout
Authorization: Bearer {your_token}
```

#### Get Profile
```http
GET /api/v1/profile
Authorization: Bearer {your_token}
```

### 2. Product Endpoints

#### Get All Products (Public)
```http
GET /api/v1/products
```

#### Get Single Product (Public)
```http
GET /api/v1/products/1
```

#### Create Product (Admin Only)
```http
POST /api/v1/admin/products
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "New Eco Product",
    "description": "Environmentally friendly product description",
    "price": 29.99,
    "stock": 50
}
```

#### Update Product (Admin Only)
```http
PUT /api/v1/admin/products/1
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "Updated Product Name",
    "price": 35.99,
    "stock": 75
}
```

#### Delete Product (Admin Only)
```http
DELETE /api/v1/admin/products/1
Authorization: Bearer {admin_token}
```

### 3. Order Endpoints

#### Get Orders (User: own orders, Admin: all orders)
```http
GET /api/v1/orders
Authorization: Bearer {your_token}
```

#### Create Order
```http
POST /api/v1/orders
Authorization: Bearer {your_token}
Content-Type: application/json

{
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 3,
            "quantity": 1
        }
    ]
}
```

#### Get Single Order
```http
GET /api/v1/orders/1
Authorization: Bearer {your_token}
```

#### Update Order Status (Admin Only)
```http
PUT /api/v1/admin/orders/1
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "status": "processing"
}
```
**Available statuses: pending, processing, shipped, delivered, cancelled**

#### Delete Order (Admin Only - only pending orders)
```http
DELETE /api/v1/admin/orders/1
Authorization: Bearer {admin_token}
```

### 4. Review Endpoints

#### Get All Reviews (Public)
```http
GET /api/v1/reviews
```

#### Get Reviews for Specific Product (Public)
```http
GET /api/v1/reviews?product_id=1
```

#### Get Single Review (Public)
```http
GET /api/v1/reviews/1
```

#### Create Review (Must have purchased the product)
```http
POST /api/v1/reviews
Authorization: Bearer {your_token}
Content-Type: application/json

{
    "product_id": 1,
    "rating": 5,
    "comment": "Excellent eco-friendly product! Highly recommended."
}
```

#### Update Review (Own review or Admin)
```http
PUT /api/v1/reviews/1
Authorization: Bearer {your_token}
Content-Type: application/json

{
    "rating": 4,
    "comment": "Updated review comment"
}
```

#### Delete Review (Own review or Admin)
```http
DELETE /api/v1/reviews/1
Authorization: Bearer {your_token}
```

## Testing Flow Suggestions

### 1. Basic Authentication Flow
1. Register a new user
2. Login with credentials
3. Get user profile
4. Logout

### 2. Admin Product Management Flow
1. Login as admin
2. Create new products
3. Update existing products
4. View all products
5. Delete a product

### 3. User Shopping Flow
1. Login as regular user
2. Browse products (public endpoint)
3. Create an order with multiple items
4. View order details
5. View order history

### 4. Review System Flow
1. Login as user
2. Create an order (to be able to review)
3. Create a review for purchased product
4. Update the review
5. View all reviews for a product

### 5. Admin Order Management
1. Login as admin
2. View all orders from all users
3. Update order status
4. Delete pending orders

## Error Responses

### Validation Errors (422)
```json
{
    "message": "Validation failed",
    "errors": {
        "field_name": [
            "Error message"
        ]
    }
}
```

### Authentication Errors (401)
```json
{
    "message": "Unauthenticated"
}
```

### Authorization Errors (403)
```json
{
    "message": "Unauthorized. Admin access required."
}
```

### Not Found Errors (404)
```json
{
    "message": "Model not found."
}
```

## Business Logic Features

1. **Stock Management**: Orders automatically reduce product stock
2. **Review Restrictions**: Users can only review products they've purchased
3. **One Review Per Product**: Users cannot review the same product twice
4. **Role-Based Access**: Admin and user roles with different permissions
5. **Order Authorization**: Users can only view/manage their own orders
6. **Validation**: Comprehensive validation for all inputs including stock availability

## Sample Data Included

- 1 Admin user and 3 regular users
- 10 eco-friendly products with realistic data
- Ready for immediate testing

Start testing with the provided credentials and explore all the endpoints!

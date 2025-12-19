# 🏗️ Architecture & Code Structure

## Purpose
Explains the "Big Picture" of the code structure, mapping key logic to specific directories and files.

## Backend Structure (Laravel)

### Requests (`app/Http/Requests`)
This directory contains custom validation logic that runs *before* the controller processes a request.

* **`LoginRequest.php`**
    * **Role:** Authentication Validation.
    * **Function:** Validates that the login input contains a valid email format and a password string before the app attempts to query the database.
    * **Note:** Also handles rate limiting (throttling) to prevent brute-force attacks.

### Controllers (`app/Http/Controllers`)
This directory contains the core logic for handling backend processes and responding to HTTP requests.

* **`AdminController.php`**
    * **Role:** Administrator Dashboard Management.
    * **Function:** Handles CRUD operations for **Vehicle Data** (adding/removing cars) and managing **User Roles** (assigning Approvers/Stakeholders).
    * **Note:** Restricted to users with the 'Admin' role.

### Auth Controllers (`app/Http/Controllers/Auth`)
This directory's main function is to set the logic for how the app's authentication (Login/Logout) works.

* **`AuthenticatedSessionController.php`**
    * **Role:** Session Manager.
    * **Function:** Handles the actual **Log In** process (creating a session) and **Log Out** process (destroying the session).
    * **Note:** Uses the `LoginRequest` to validate data before attempting to sign the user in.

### Routes (`routes/`)
This directory maps URL endpoints (e.g., `/dashboard`, `/login`) to the Controllers that handle them.

* **`auth.php`**
    * **Role:** Authentication Routes.
    * **Function:** Defines the routes that are typically accessible by **guests** (unauthenticated users), such as the Login page (`/login`), Forgot Password, and Registration.
    * **Note:** Usually separated from the main logic to keep the file structure clean.

* **`web.php`**
    * **Role:** Main Application Routes.
    * **Function:** Defines the primary endpoints for the **Fleet System**, including the Dashboard, Vehicle Request forms, and Approval actions.
    * **Note:** Routes here are typically protected by `middleware('auth')`.

## Frontend Structure (Blade Template)

* **`resources/views/pdf/pdfGenerator.blade.php`**: Acted as the base route or home page for the app.
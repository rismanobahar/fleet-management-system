# 🏗️ Architecture & Code Structure

## Purpose: Explains the "Big Picture" of your code. Your Content: This is where your "Folder and File list Detail" lives.

## Backend Structure (Laravel)

### Controllers (`app/Http/Controllers`)
This directory contains the logic for handling backend processes and HTTP requests.

* **`FaiSystemItemController.php`**: 
    * **Role:** Main Resource Controller.
    * **Function:** Handles CRUD operations for the QA check items.

* **`PdfController.php`**: 
    * **Role:** Reporting Engine.
    * **Function:** Generates PDF reports based on daily logs.
    * **Note:** Handles Dompdf integration and specific rendering for Chinese characters.

## Frontend Structure (Blade Template)
    * **`resources/views/pdf/pdfGenerator.blade.php`**: Acted as the base route or home page for the app.
# Product Peek

A simple, fast product catalog built with core PHP and JavaScript.
The goal of this project was to build a dynamic product listing page (similar to an e-commerce page).

It features a fixed layout where the sidebar and header stay put, and only the product grid scrolls. All filtering and pagination happen instantly via AJAX (no page reloads).

## Features

* **Dynamic Filtering:** Filter by Category, Price Range, and Search text input.
* **Dual-Handle Price Slider:** Uses `noUiSlider` to select min/max prices easily.
* **AJAX Pagination:** Browse through pages without refreshing the browser.
* **Sorting:** Sort by Newest, Price Low-to-High, and Price High-to-Low.
* **Fixed Layout:** The sidebar and pagination bar remain visible while you scroll through products.
* **Responsive:** Works on desktop and adjusts for smaller screens.

## Tech Stack

* **Backend:** PHP (Core), MySQL (PDO)
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla ES6)
* **Database:** MySQL
* **Libraries:** `noUiSlider` (for the price slider only)

## Project Structure

Here is how the folders are organized. I separated the logic (`src`) from the public-facing files (`public`) for better security and organization.

```text
ProductPeek/
├── public/
│   ├── assets/
│   │   ├── css/styles.css      # Main styling and layout logic
│   │   └── js/app.js           # Handles AJAX calls, slider, and events
│   ├── api.php                 # Returns JSON data for the frontend
│   └── index.php               # The main interface
└── src/
    ├── db.php                  # Database connection settings
    └── products.php            # Functions to fetch/filter data
# Multi-City Reservation with Layover Cost

## Project Description

The Multi-City Reservation System is a PHP-based web application that allows passengers to select multiple cities for a one-way journey and automatically calculates the total reservation fare, including additional layover costs.

Passengers can select up to 3 cities, choose add-on services, and enter their personal details and special notes.

## Features

- Enter Passenger Name
- One-Way Multi-City Flight Type
- Select Add-on Services:
  - Meal
  - Wi-Fi
- Select up to 3 Cities:
  - Delhi
  - Mumbai
  - Dubai
  - London
- Password Input
- Add Special Notes
- Automatic City Fare Calculation
- Automatic Layover Cost Calculation
- Display Final Reservation Bill

## City Fare Details

| City | Base Fare |
|---|---:|
| Delhi | ₹4,000 |
| Mumbai | ₹3,500 |
| Dubai | ₹12,000 |
| London | ₹25,000 |

## Layover Cost Calculation

An additional charge of ₹2,000 is applied for every additional city.

**Formula:**

```text
Layover Cost = (Number of Cities - 1) × 2000

Final Fare = Total City Fare + Layover Cost
```

## Example Calculation

Suppose a passenger selects:

- Delhi
- Mumbai
- Dubai

Calculation:

- Delhi Fare = ₹4,000
- Mumbai Fare = ₹3,500
- Dubai Fare = ₹12,000
- Total City Fare = ₹19,500
- Layover Cost = (3 - 1) × ₹2,000 = ₹4,000

**Final Total = ₹23,500**

## Technologies Used

- PHP
- HTML5
- CSS3

## Project Structure

```text
Multi-City-Reservation/
│
├── index.php
├── style.css
└── README.md
```

## How to Run the Project

1. Install and open XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start Apache from the XAMPP Control Panel.
4. Open your browser.
5. Visit:

```text
http://localhost/Multi-City-Reservation/
```

## PHP Concepts Used

- Variables
- Functions
- Associative Arrays
- If-Else Conditions
- Foreach Loop
- POST Method
- Count Function
- Null Coalescing Operator
- HTML Forms
- Arithmetic Operations
- Dynamic Fare Calculation

## Database

This project does not require a database. It uses PHP form handling to calculate and display the reservation fare dynamically.

## Future Improvements

- Add Meal and Wi-Fi service charges.
- Implement password verification.
- Add passenger booking records.
- Integrate a database.
- Add payment functionality.

## Author

Khushboo Singh

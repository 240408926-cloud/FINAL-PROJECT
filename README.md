# Digital Restaurant Menu & Direct Ordering System

CMP309 Web Programming Final Project — Biruni University

## Student Information
- **Name:** Saif Aljaberi
- **Student ID:** 240408926
- **GitHub Repository:** https://github.com/240408926-cloud/FINAL-PROJECT

## Project Overview
A full-stack digital restaurant menu and direct ordering web application where customers can browse menu items by category (Mains, Desserts, Drinks), add items to a cart, register/log in, place orders, and view their order history. Prices are displayed in Turkish Lira (TL).

## Tech Stack
- **Frontend:** HTML5, CSS3, Bootstrap 5, Vanilla JavaScript (`fetch`, `localStorage`)
- **Backend:** PHP (PDO, `$_SESSION`, `password_hash` / `password_verify`)
- **Database:** MySQL (`restaurant_db` — 5 tables: `users`, `categories`, `menu_items`, `orders`, `order_items`)

## How to Set Up and Run

### Option 1: One-Command Terminal Startup (Recommended on Windows with XAMPP at `C:\xampp`)
Open a terminal inside the `restaurant-menu` folder and run:

```bash
npm run restaurant
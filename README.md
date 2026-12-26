# Lara-Proj-AIBJ2-Badana-Patigayon-Rojas

# Daily Grind Café — Multi-Page Laravel Web Application

Group Information
- Section: AIBJ2
- Theme: Local Café Website — Daily Grind Café
- Group Members:
  - Member 1 (Group Leader): Vince B. Badana
  - Member 2: Johanne P. Patigayon
  - Member 3: Rica Mae Rojas

Module Assignments and Git Branches

Member 1: Vince B. Badana
- Assigned Module: Project Setup, Master Layout, and Home Page
- Branch Name: `dev-member1-Badana`
- Features and JavaScript Functionality: Master Blade layout (`layouts/app.blade.php`), responsive navigation bar and footer, Hero section, Café intro, Featured Products grid (beverages and local pastries), Dark/Light mode toggle

Member 2: Johanne P. Patigayon
- Assigned Module: Categories, Login and Dashboard Design, and About Page
- Branch Name: `dev-member2-Patigayon`
- Features and JavaScript Functionality:
  - Categories: groups the café products. Staff and Admin can list, search, add, view and edit categories. JavaScript is used for the live search and the delete confirmation modal
  - Login and dashboard design: café colors, fonts and background from the Home page for the login, register, dashboard and navigation, including the mobile menu
  - About Page: Café background story, Mission and Vision, Team/Staff cards, animated number counters

Categories table (`categories`)

| Column | Type | Notes |
|---|---|---|
| `id` | Primary key | |
| `name` | String | Required and unique |
| `description` | Text | Optional |
| `created_at`, `updated_at` | Timestamps | |

Relationship: one category has many products, and one product belongs to one category. The `products` table has an optional `category_id` column.

Categories routes (login required, for Staff and Admin)

| Method | URL | What it does |
|---|---|---|
| GET | `/categories` | List, live search and pagination |
| GET | `/categories/create` | Add form |
| POST | `/categories` | Save a new category |
| GET | `/categories/{category}` | View one category |
| GET | `/categories/{category}/edit` | Edit form |
| PUT/PATCH | `/categories/{category}` | Save the changes |
| DELETE | `/categories/{category}` | Delete, Admin only |

Admin-only delete: the server checks the `delete-records` gate, so Staff get a 403 error. The Delete button is also hidden from Staff. A category that still has products cannot be deleted.

Member 2 Screenshots

Login

![Login](screenshots/login.png)

Dashboard

![Dashboard](screenshots/dashboard.png)

Categories List

![Categories List](screenshots/categories_list.png)

Live Search

![Categories Live Search](screenshots/categories_search.png)

Create with a Validation Error

![Create Category with an Error](screenshots/categories_create_error.png)

Show Category

![Show Category](screenshots/categories_show.png)

Edit Category

![Edit Category](screenshots/categories_edit.png)

Delete Confirmation Modal

![Delete Category Modal](screenshots/categories_delete_modal.png)

Member 3: Rica Mae Rojas
- Assigned Module: Contact Page
- Branch Name: `dev-member3-Rojas`
- Features and JavaScript Functionality: Contact form (name, email, subject, message) and café contact details, Client-side form validation with error and success messages

Page Screenshots

Home Page

![Home Page 1](screenshots/home_1.png)

![Home Page 2](screenshots/home_2.png)

![Home Page 3](screenshots/home_3.png)

About Page

![About Page 1](screenshots/about.png)

![About Page 2](screenshots/about_1.png)

![About Page 3](screenshots/about_2.png)

Contact Page

![Contact Page 1](screenshots/contacts.png)

![Contact Page 2](screenshots/contacts_1.png)

![Contact Page 3](screenshots/contacts_2.png)

Steps to Run the Project Locally

1. Clone the repository
   ```bash
   git clone https://github.com/<your-github-username>/Lara-Proj-AIBJ2-Badana-Patigayon-Rojas.git
   cd Lara-Proj-AIBJ2-Badana-Patigayon-Rojas
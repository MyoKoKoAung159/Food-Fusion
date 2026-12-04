# FoodFusion — Community Recipe & Culinary Resource Website

> **Your hub for culinary creativity and community. Explore, share, and celebrate the art of cooking!**

FoodFusion is a back-end web application where home cooks can discover recipes, share their own dishes in the Community Cookbook, download culinary resources, learn from educational resources, and get in touch with the team. Admins manage recipes, resources, events, and team members from the same site.

![Home page](images/01-home.png)

## ✨ Features

- **Home page**
  - Welcome hero, featured recipes with images, titles, descriptions, and categories
  - Upcoming cooking events in a carousel (name, description, and date)
  - Search for recipes from the navigation bar
  - "Join Us" button shown to visitors who are not logged in, hidden once logged in
- **Recipe Collection**
  - Browse recipes with pagination, newest first
  - Search by keyword, with a "No recipes available" message when nothing matches
  - "View Recipe" opens the full recipe details page (ingredients, instructions, prep/cook time, servings)
  - Admins see an "Add Recipe" button; regular users do not
- **Community Cookbook**
  - Community posts with title, content, and photo, plus a "See More" link for the full post
  - Logged-in users can create a post and delete their own posts
  - Visitors who are not logged in are asked to log in before posting
  - "No posts available. Be the first to share!" when the section is empty
- **Culinary Resources**
  - Downloadable resources (PDFs, images, and similar files)
  - Downloading requires logging in — visitors see "Please log in to download resources"
  - Admins can create new resources with file upload
- **Educational Resources**
  - Learning resources with type, description, image, and downloadable file
- **About Us**
  - Culinary philosophy, team members with their details from the database
  - Admins see an "Add Team Member" button and can add a member through a modal
  - "No team members available" when the database is empty
- **Contact Us**
  - Logged-in users can send a message with inquiry type, an optional recipe request, and feedback
  - Visitors who are not logged in see a warning and the submit button is disabled
  - Messages are saved to the database, with a "Your message has been sent successfully!" confirmation
- **Accounts & roles**
  - Register and log in (first name, email, password — minimum 6 characters, passwords must match)
  - Admin and regular user roles control what each person can see and do
  - Failed logins are counted; after 3 failed attempts the account is locked for 3 minutes

## 📱 Screenshots

### Home

| Home | Home — featured recipes & events |
| --- | --- |
| ![Home page](images/01-home.png) | ![Home page, featured recipes](images/02-home-2.png) |

### About Us

| About Us | About Us |
| --- | --- |
| ![About Us page](images/03-about-us.png) | ![About Us page](images/04-about-us-2.png) |

### Recipe Collection

| Recipe Collection | Recipe Collection |
| --- | --- |
| ![Recipe Collection page](images/05-recipe-collection.png) | ![Recipe Collection page](images/06-recipe-collection-2.png) |

### Community Cookbook

| Community Cookbook | Community Cookbook |
| --- | --- |
| ![Community Cookbook page](images/07-community-cookbook.png) | ![Community Cookbook page](images/08-community-cookbook-2.png) |

### Culinary & Educational Resources

| Culinary Resources | Culinary Resources | Educational Resources |
| --- | --- | --- |
| ![Culinary Resource page](images/09-culinary-resource.png) | ![Culinary Resource page](images/10-culinary-resource-2.png) | ![Educational Resource page](images/11-educational-resource.png) |

### Contact Us & Admin views

| Contact Us | Admin — Recipe Collection | Admin — Culinary Resources |
| --- | --- | --- |
| ![Contact Us page](images/12-contact-us.png) | ![Admin view of Recipe Collection](images/13-admin-recipe-collection.png) | ![Admin view of Culinary Resources](images/14-admin-culinary-resource.png) |

| Admin — About Us | Logged in — Community Cookbook |
| --- | --- |
| ![Admin view of About Us](images/15-admin-about-us.png) | ![Login view of Community Cookbook](images/16-login-community-cookbook.png) |

## 🛠️ Tech Stack

| Area | Technology |
| --- | --- |
| Back-end | PHP |
| Database | MySQL |
| Front-end | HTML, CSS, JavaScript |
| Responsive UI | Bootstrap |
| Version control | Git / GitHub |

## 🏗️ Architecture

A classic PHP + MySQL web application:

- **Presentation** — PHP pages for Home, About Us, Recipe Collection, Community Cookbook, Culinary Resources, Educational Resources, and Contact Us, styled with Bootstrap for responsiveness on all screen sizes
- **Logic** — user registration and login, role-based access (admin vs. user), recipe search and pagination, community posts, file uploads, and contact messages
- **Data** — MySQL database with 8 related tables (see below), using foreign keys to keep data consistent

## 🗄️ Database

The schema is in [`database/schema.sql`](database/schema.sql), reconstructed from the Entity-Relationship Diagram in the project document — check the ENUM values and column lengths against your code before using it, as a few were not legible in the diagram.

![Entity-Relationship Diagram of FoodFusion](images/17-erd.png)

| Table | Purpose |
| --- | --- |
| `users` | Accounts — first name, last name, email, hashed password, role, failed-login count, lock-until time, created date |
| `recipes` | Recipes — title, description, ingredients, instructions, category, difficulty, author, prep/cook time, servings, image and video URLs |
| `events` | Cooking events — name, description, date and time, location, organiser, image and video URLs |
| `educational_resources` | Learning resources — resource type, description, image URL, file path, upload date |
| `downloadable_resources` | Downloadable files linked to a recipe — resource type, description, file path, upload date |
| `team_members` | Team profiles — name, role, bio, profile image, author |
| `contact_us` | Contact messages — user, email, inquiry type, recipe request, feedback |
| `community_posts` | Community posts — user, title, content, photo, created date |

Relationships: `recipes.author_id → users.id`, `downloadable_resources.recipe_id → recipes.id`, `team_members.author_id → users.id`, `contact_us.user_id → users.id`, `community_posts.user_id → users.id`.

> ⚠️ **Do not upload a database dump containing real user data.** The schema file here contains table definitions only — no user rows, emails, or password hashes. Keep database credentials out of the repository (use environment variables or a local config file that is not committed).

## 🔒 Security

- **Authentication & authorisation** — registration and login with role-based access; features such as downloading resources and adding recipes are limited to the right users
- **Password hashing** — passwords are hashed with `password_hash()` and checked with `password_verify()`; they are never stored in plain text
- **Account lockout** — after 3 failed login attempts the account is locked for 3 minutes, with a clear error message showing the attempts left
- **Input validation** — required fields are checked on registration and login (first name, email, password, passwords must match, minimum 6 characters), with specific error messages
- **File upload security** — uploaded files are stored in a restricted directory, file types are validated (JPG, JPEG, PNG, GIF, and PDF), file names are sanitised to prevent directory traversal, and unique names avoid overwriting
- **Session management** — sessions are started with `session_start()`, session IDs are regenerated periodically to guard against hijacking, and the session ends on logout
- **Error handling** — users see friendly error messages without technical details; full error logs are available to administrators only

## 🚀 Getting Started

### Prerequisites

- PHP 8 (or the version your code targets)
- MySQL 8
- A web server (Apache / XAMPP, or PHP's built-in server for local testing)

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/MyoKoKoAung159/Food-Fusion
   cd Food-Fusion
   ```

   Replace `https://github.com/MyoKoKoAung159/Food-Fusion` with your repository's URL, and `Food-Fusion` with your folder name if it differs.

2. Create the database:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   Or import `database/schema.sql` using MySQL Workbench / phpMyAdmin.

3. Update the database connection settings in the PHP code to point to your MySQL server (host, database name, username, and password). Do not commit real credentials.

4. Run it locally, for example with PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

   Then open http://localhost:8000/index.php in your browser.

## ▶️ How to Use

1. Open the home page and browse featured recipes and upcoming events.
2. **Register** an account, then log in.
3. Use **Recipe Collection** to search and view recipes.
4. Go to **Community Cookbook** and create a post to share a recipe, tip, or experience.
5. Download resources from **Culinary Resources** and **Educational Resources** while logged in.
6. Send a message from **Contact Us**.
7. As an admin, add recipes, resources, events, and team members from the admin views.

## ✅ Testing

Testing was done across the main areas of the site, and in each case the actual result matched the expected result:

| Area | What was tested | Result |
| --- | --- | --- |
| Login | Correct login, wrong password, unregistered email, lock after 3 failed attempts, login during lockout, empty email/password, password hashing, session creation | All passed |
| Register | Valid registration, empty first name / email / password, short password, mismatched passwords | All passed |
| Home page | "Join Us" button visibility, recipes display, "View Recipe" redirect, events carousel, responsive recipe cards | All passed |
| About Us | "Add Team Member" button for admins only, team member display, add-member modal, empty-state message | All passed |
| Recipe Collection | Pagination, search, "View Recipe", admin "Add Recipe" button, sorting by newest first, responsiveness | All passed |
| Community Cookbook | Create post, invalid image format, delete own post, "See More", posting without login, empty-state message | All passed |
| Culinary Resources | Admin "Create Download Resource" button, download blocked when logged out, download when logged in, valid and failed uploads | All passed |
| Contact Us | Form blocked when logged out, missing inquiry type, valid submission saved to the database | All passed |

## 🧩 Challenges & What Was Learned

- **Database design** — working out the relationships between users, recipes, downloadable resources, and post feedback, and keeping the design normalised with primary and foreign keys, was the hardest part; the ERD was used to plan it first.
- **Authentication & security** — building a secure login and sign-up system with password hashing and account lockout, and keeping the logged-in user in the session across pages.
- **Responsive UI** — making the navigation, footer, recipe cards, resources, and contact form work on different screen sizes, using Bootstrap.
- **File uploads** — validating file type and size on the server, storing files in a secure folder, and giving uploads unique names to avoid overwriting and malicious files.

What was learned: PHP, MySQL, HTML, CSS, and JavaScript for dynamic features (registration, file upload, database interaction); basic security (password hashing, input validation, session control, role-based access); and relational database design with normalisation and foreign keys.

## 🔮 Future Improvements

- **Version control** — use Git with branching so new features (for example, a new recipe category) can be developed without disturbing the live code, and so changes can be tracked and rolled back.
- **Continuous integration** — automatically test and integrate code changes into the main branch (for example with GitHub Actions or Jenkins), so new features do not break existing functionality.
- **Cloud deployment** — deploy on AWS, Azure, or Google Cloud for scalability, high availability, automatic backups, and a CDN, so the site handles peak traffic (for example during a cooking event) reliably.
- **More features** — recipe ratings and comments, saved/favourite recipes, and richer search and filtering.

## 📚 References

- Edrawsoft, 2024. *UML Class Diagram Examples.* https://www.edrawsoft.com/example-uml-class-diagram.html

## 📄 License

This project is shared for portfolio and learning purposes. Add a `LICENSE` file if you want to release it under a specific open-source licence.

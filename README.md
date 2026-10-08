# Freelancer Marketplace Platform

A full-stack web application for a freelance service marketplace. The platform connects clients, freelancers, and platform administrators, providing tools for listing services, managing orders, communicating via direct messaging, submitting service reviews, and managing platform governance.

## Technologies Used

- **Backend**: PHP 8.x (PDO SQL abstraction, native session management, server-side data processing)
- **Database**: SQLite 3 (relational schema enforcement, foreign key constraints, cascading deletes)
- **Frontend**: Server-Side Rendered HTML5, modular CSS3 (Flexbox & CSS Grid layouts)
- **Security**: Prepared SQL statements (SQL injection prevention), password hashing via `password_hash()` (Bcrypt), input sanitization, role-based access control
- **Environment & Scripting**: Bash / Shell scripting (`setup.sh`) for automated database setup and environment initialization

## Architecture Overview

The codebase is structured following a modular model-action-view pattern:

- **Data Models (`database/`)**: Manages SQLite connections via PDO and encapsulates entity queries within dedicated PHP class files (`accounts-class.php`, `services-class.php`, `requests-class.php`, `categories-class.php`, `messages-class.php`, `comments-class.php`).
- **Controller Actions (`action/`)**: Endpoint scripts responsible for handling form submissions, session checks, authorization, data mutations, payment simulation, and image uploads.
- **View Templates (`viewer/`)**: Server-rendered view scripts generating layout structures for user profiles, service pages, order workflows, and administrative control panels.
- **Stylesheets (`css/`)**: Page-specific and shared CSS files providing dedicated layout rules without reliance on third-party frameworks.
- **Media Storage (`docs/`)**: File storage directories for uploaded user profile pictures (`docs/pfp`) and service media (`docs/service`).

## Platform Features

### User & Authentication Management
- Account registration with validation for email, username, phone number, and password.
- Secure login and logout flow backed by PHP session management.
- User profile editing, including username, password, email, and custom profile picture uploads.
- Account role elevation from standard client account to freelancer.

### Client Services
- **Service Discovery**: Browse available services filtered by category, price, and user ratings.
- **Order Placement**: Initiate service requests and simulate the checkout/payment lifecycle.
- **Seller Interaction**: Communicate directly with freelancers prior to or during order fulfillment.
- **Reviews & Ratings**: Submit star ratings (1 to 5) and textual feedback upon completion of hired services.

### Freelancer Capabilities
- **Service Management**: Create, edit, and delete service listings with details such as category, pricing, estimated delivery time, description, and image uploads.
- **Order Fulfillment**: View pending client requests, respond to inquiries, send custom service offers, and mark orders as completed once delivered.
- **Freelancer Profile**: Display specialized skills, category qualifications, and professional bio.

### Messaging System
- Contextual direct messaging system linked to specific order requests between clients and freelancers.
- Real-time conversation thread history per service request.

### Administration & Platform Governance
- Dedicated admin portal for overseeing system activity.
- Category management allowing administrators to add or remove service categories.
- User elevation capabilities to assign administrative privileges to selected accounts.
- Governance tools to oversee accounts and ensure platform integrity.

## Project Directory Structure

```
ltw-proj/
├── action/                  # Request handling and controller action scripts
│   ├── add-category.php
│   ├── add_freelancer_offer.php
│   ├── add_request_pending.php
│   ├── become_freelancer.php
│   ├── check_auth.php
│   ├── check_register.php
│   ├── complete_request.php
│   ├── delete_service.php
│   ├── edit_profile.php
│   ├── payment_simulation.php
│   ├── promote_user.php
│   ├── save_comment.php
│   ├── send_message.php
│   └── ...
├── css/                     # Modular layout and component stylesheets
│   ├── admin.css
│   ├── auth.css
│   ├── category.css
│   ├── general.css
│   ├── profile.css
│   ├── service.css
│   └── ...
├── database/                # Database schema, connection, and data models
│   ├── accounts-class.php
│   ├── categories-class.php
│   ├── comments-class.php
│   ├── connect.php
│   ├── database.sql
│   ├── messages-class.php
│   ├── requests-class.php
│   └── services-class.php
├── docs/                    # Uploaded user media and storage assets
│   ├── pfp/                 # Profile pictures
│   └── service/             # Service listing media
├── drawables/               # Vector icons and core graphic assets
├── viewer/                  # Front-end view templates and user interfaces
│   ├── admin.php
│   ├── becomefreelancer.php
│   ├── category.php
│   ├── edit_service.php
│   ├── firstpage.php
│   ├── freelancer-space.php
│   ├── profile.php
│   ├── request.php
│   └── service.php
├── index.php                # Application entry point and session redirect
└── setup.sh                 # Environment initialization and database reset script
```

## Database Schema Overview

The relational database model consists of the following core entities:

- **Account**: Primary account identity storing user credentials, contact details, and profile images.
- **User**: Standard client record extending an Account.
- **Freelancer**: Specialized profile extending Account with bio and skill mappings.
- **Admin**: Elevated privilege flag linked to an Account.
- **Category**: Service taxonomy and classification system.
- **Service**: Marketplace service offering linked to a Freelancer and Category.
- **Service_img**: Media attachment paths associated with listed services.
- **Freelancer_skills**: Junction table linking Freelancers to Categories.
- **Payment**: Represents order transactions, tracking status (`pending`, `completed`) between clients and services.
- **Message**: Order-bound communication messages between clients and service owners.
- **Review**: Service ratings and written feedback left by clients post-completion.

## Setup and Running Locally

### Prerequisites

Ensure the following tools are installed on your environment:

- **PHP** (version 8.0 or higher) with `pdo_sqlite` enabled
- **SQLite3** CLI utility
- **Bash environment** (Linux, macOS, or Git Bash / WSL on Windows)

### Installation Steps

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd ltw-proj
   ```

2. **Initialize the Database and Reset Assets**:
   Run the setup script to create the SQLite database schema, populate initial seed data, and prepare image storage paths:
   ```bash
   chmod +x setup.sh
   ./setup.sh
   ```

   *Manual Setup (Windows PowerShell / CMD / Command Prompt)*:
   If running on Windows PowerShell or CMD without Bash:
   ```powershell
   # In PowerShell:
   Get-Content database/database.sql | sqlite3 database/mydb.db

   # Or in CMD:
   cmd /c "cd database && sqlite3 mydb.db < database.sql"
   ```

3. **Start the PHP Built-in Web Server**:
   ```bash
   php -S localhost:9000
   ```

4. **Access the Application**:
   Open your web browser and navigate to:
   ```
   http://localhost:9000
   ```

## Demo Credentials

The database script initializes pre-configured user accounts for testing different platform roles:

| Role | Email | Password | Username |
|---|---|---|---|
| Admin | `joanapinto@gmail.com` | `pass1246` | `joana_pinto12` |
| Freelancer | `joaogomes@gmail.com` | `pass2356` | `joaogomes1` |
| Client / User | `sebasventura@gmail.com` | `pass4444` | `sebasventura` |

# Pet Store Web Application

**Developed by Shirval Custis**

## Project Overview

This project focused on building a PHP and MySQL web application for managing pet store records. The application allows users to view, edit, and delete store information, with validation to catch bad input before it reaches the database. It also includes an image carousel with my own images and an RSS feed.

## 1. Home Page

The home page features an image carousel that displays my own images.

![Carousel Screenshot](img/carousel.png)

## 2. Pet Store Records

The index page displays pet store records pulled from a MySQL database, giving users one place to review store information and choose a record to edit or delete.

![Index Screenshot](img/index2.png)

## 3. Features

### Feature 1: Editing Records

![Edit Pet Store Screenshot](img/editpetstore.png)

**What I Built:**

I created an edit page (`edit_petstore.php`) that allows users to update the information for an existing pet store.

**Why It Matters:**

Store information can change, so users need a way to keep records accurate without removing and recreating them.

### Feature 2: Input Validation

![Passed Validation Screenshot](img/passedpetstore.png)

![Failed Validation Screenshot](img/failedpetstore.png)

**What I Built:**

I added input validation with feedback that shows users whether their changes passed or failed.

**Why It Matters:**

Validation helps catch bad input before it reaches the database and lets users know when something needs to be corrected.

### Feature 3: Deleting Records

![Delete Record Prompt Screenshot](img/deleterecord.png)

![Successfully Deleted Record Screenshot](img/deletedrecord.png)

**What I Built:**

I added a delete option with a confirmation prompt, followed by a message once the record has been removed.

**Why It Matters:**

The prompt gives users a chance to cancel, which helps prevent records from being deleted by accident.

### Feature 4: RSS Feed

![RSS Feed Screenshot](img/rss.png)

**What I Built:**

I included an RSS feed within the application.

**Why It Matters:**

It brings updates from an outside source directly into the site.

## 4. Technologies and Tools

- **PHP:** Handled the application logic and form processing.
- **MySQL:** Stored the pet store records.
- **HTML:** Structured the web pages.
- **CSS:** Styled the pages and layout.

## 5. Project Takeaways

This project gave me practical experience connecting a web application to a database, managing records, and validating user input. It also strengthened my understanding of how front-end pages and back-end code work together.
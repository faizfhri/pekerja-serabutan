# Pekerja Serabutan

A marketplace for freelance services such as web development, graphic design, mobile development and data analysis. The name means "odd-job worker" in Indonesian. Three of us built it in 2023 for a web programming class at Universitas Padjadjaran.

**[Read about the project](https://faizfahri.dev/projects/pekerja-serabutan/)**

![Service page with a price, description and reviews](images/service-page.png)

*The site is in Indonesian. The names and reviews are sample data.*

## What you can do

- **Order a service.** Pick one by category, read its reviews, and send a request.
- **Sell a service.** Open your own shop from the same account and add services with photos.
- **Follow an order.** The seller accepts it, does the work and marks it as done. The buyer then accepts the result or sends it back.
- **Chat** with other users.

You can have one active order at a time.

## My part

- The service page
- The ordering flow, and accepting or refusing the finished work
- Reviews
- Photo uploads, and keeping the main pages for logged-in users only

## Run it on your computer

You need PHP 7.4 or newer, Composer, and MySQL or MariaDB.

1. Install the framework:

   ```bash
   composer install
   ```

2. Create a database called `serabutan`, then import `database/serabutan.sql`.
3. Copy `env` to `.env` and fill in your database details.
4. Start the site, then open http://localhost:8080:

   ```bash
   php spark serve
   ```

Two sample accounts, both with the password `contoh123`:

| Email | Role |
|---|---|
| `rani@example.com` | Buyer |
| `dimas@example.com` | Seller |

## About this version

This is a cleaned-up copy of our class repo. The user data and photos are replaced with samples, the database file has a column the chat needed, and the "Refuse" button works again.

It's a class project, so don't use it for a real site as it is. For example, passwords are stored with MD5, which isn't safe.

## Built with

PHP, CodeIgniter 4, MySQL, JavaScript and CSS. The plus icon is by [Icons8](https://icons8.com).

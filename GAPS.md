# Metro Mall: What Is Missing

Found by reading the code. The database queries and login security have since been fixed and tested; the items below are what is still open.

## What the project is today

A visitor browses **category → sub-category → product**, logs in and clicks **Buy**. That saves the product name, price and date. An admin manages the catalogue and views users, orders and enquiries.

## Decide this first: what is Metro Mall?

The answer decides which gaps matter.

| Option                       | Meaning                                                             | What to build                                                                                |
| ---------------------------- | ------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| **A. Mall information site** | People learn about shops, offers and services, then visit in person | A list of shops (name, floor, category, timings), events, offers, enquiries. Remove **Buy**. |
| **B. Online store**          | People order and pay on the website                                 | Everything in the "Online store" section below                                               |
| **C. Marketplace**           | Many shops in the mall sell through one site                        | Option B, plus shop accounts, per-shop stock and orders, and payouts                         |

The About page describes a physical mall with many shops, but the database has no "shop" at all, and the site has a **Buy** button. For a learning or college project, **B** is the simplest to finish from here.

## 1. Fix first: security

| Problem                                                          | What can happen                                                  | Where                                         |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | --------------------------------------------- |
| Text is printed without escaping                                 | A script typed into the enquiry form runs in the admin's browser | `contact.php`, `admin/enquiry.php` and others |
| Deletes happen through plain links, with no request check        | A link on another site can delete records                        | Admin list pages                              |
| Default admin password `admin123`, and no way to change it | Easy to guess | `database/metro.sql` |
| No limit on login attempts | Passwords can be guessed by trying many | Both logins |

## 2. Broken features

| Feature                     | Problem                                                                                                          |
| --------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| Edit product | Form opens empty; saving blanks the text fields (images are now kept) |
| Add service                 | The form saves nothing                                                                                           |
| Change password             | Does nothing, for both users and admin                                                                           |
| Enable / Disable            | Saved, but the public site shows disabled items anyway                                                           |
| "Latest product" flag       | Saved but never used; the sidebar shows four copies of one placeholder                                           |
| Product page | The main product image is left empty on `buy.php` |
| My Order | The Delete button does nothing |
| Delete user | The button on the users page links nowhere |
| Registration | Only one qualification is saved |
| Add product                 | Sub-category list is not filtered by the chosen category                                                         |

## 3. Online store: missing business logic

"Business logic" means the rules the business follows, beyond saving and showing data.

| Area                     | Missing now                             | Rule to add                                                  |
| ------------------------ | --------------------------------------- | ------------------------------------------------------------ |
| **Cart**                 | One click buys one item                 | Add several items, change quantity, then check out           |
| **Stock**                | Products never run out                  | Store a quantity; reduce it on order; block orders at zero   |
| **Order record**         | Only product name and price             | Order number, product ID, quantity, total, delivery address  |
| **Order status**         | None                                    | Placed → Confirmed → Shipped → Delivered, or Cancelled       |
| **Payment**              | None                                    | Start with Cash on Delivery; add a payment gateway later     |
| **Cancel and return**    | None                                    | Allow cancel before shipping; set a return window            |
| **Pricing**              | Prices stored as text                   | Store as numbers; sale price must not exceed MRP             |
| **Offers**               | Just a picture and text                 | Start date, end date, discount, which products it applies to |
| **Delivery**             | None                                    | Delivery areas and charges                                   |
| **Tax and invoice**      | None                                    | GST and a printable bill                                     |
| **Duplicate orders**     | Refreshing after Buy orders again       | Redirect after saving an order                               |
| **Customer account**     | Cannot edit profile or recover password | Edit profile, forgot password, log in by email               |
| **Admin view of orders** | Shows a user number only                | Show customer name, phone, address; update status            |
| **Reports**              | Empty admin home page                   | Today's orders, sales total, low stock                       |
| **Enquiries**            | List and delete only                    | Date, status (new or answered), a way to reply               |

## 4. Smaller gaps

- No product search, filter or sort on the public site.
- Service pictures link nowhere.
- The About text mixes in figures about the Dubai Mall.
- Profile shows gender as `1` or `2` and qualification as `10`, `12` or `15`.
- No README with setup steps, and no tests.

## Suggested order of work

1. Escape printed text and add a request check to forms and delete links.
2. Add change password, then replace the default admin password.
3. Fix the broken features.
4. Link records by ID (categories and products are linked by name, so renaming breaks them).
5. Add cart, stock, order status and Cash on Delivery.
6. Add the rest as needed.

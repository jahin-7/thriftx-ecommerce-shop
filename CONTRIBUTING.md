# Contributing to ThriftX

Thanks for taking the time to help. Bug reports, fixes, docs and ideas are all welcome.

## Before you start

- For anything bigger than a small fix, open an issue first so we can agree on the approach before you spend time on it.
- Check the [open issues](https://github.com/jahin-7/thriftx-ecommerce-shop/issues) so you don't duplicate work.
- Found a security problem? Don't open a public issue. See [SECURITY.md](SECURITY.md).

## Setting up

You need XAMPP (Apache, MySQL, PHP).

1. Clone into your XAMPP `htdocs` folder.
2. Create a `thriftx` database in phpMyAdmin and import `database_setup.sql`.
3. Point `config/db.php` at your local database. Don't commit your credentials.
4. Make sure `seller/uploads/` is writable, then open `http://localhost/<folder>/`.

## Making a change

1. Fork the repo and create a branch from `main` (for example `fix/short-description`).
2. Keep each PR to one change. Small PRs get reviewed faster.
3. Write commit messages that say what changed and why, in plain words.
4. Update the README or docs if behaviour changes.

## Checks

There's no automated test suite yet, so please click through what you touched as each role it affects:

- **Customer:** browse, search, cart, checkout
- **Seller:** add/edit a product with an image, see orders
- **Admin:** user and product management, activity log

Check both light and dark theme if you touched UI.

## Project rules

- Any query that includes user input must use prepared statements. No string-built SQL.
- Escape output with `htmlspecialchars` when echoing user content.
- Check the logged-in role on every admin/seller page, not just in the menu.
- Every page starts with `require_once` of `includes/csrf.php`, and every POST form needs `<?= csrf_field() ?>` inside it. Without the token the request is rejected with 403.
- Schema changes go in `database_setup.sql` and need a note in the PR about how to update an existing database.

## Pull requests

Fill in the PR template, link the issue it closes (`Closes #12`), and add screenshots for anything visual. I'll review as soon as I can and may ask for changes. That's normal, not a rejection.

By contributing you agree that your work is released under this repository's licence, and that you'll follow the [Code of Conduct](CODE_OF_CONDUCT.md).

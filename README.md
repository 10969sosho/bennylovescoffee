# Benny Loves Coffee

A Laravel storefront for browsing coffee, choosing variants, and placing orders.

A shopper can add the same variant to a cart more than once. The combined quantity must still fit the available stock. When staff edit a variant later, past orders should keep their original details.

The [order scenarios](tests/Feature/BugFixesTest.php) describe these cases along with order numbering and product deletion. See [storefront routes](routes/web.php) for the customer journey.

## Local data

Point the application at an empty development database and run `php artisan migrate` after configuring Laravel. The [migrations](database/migrations/) define the schema. Keep SQLite files and customer data outside version control.

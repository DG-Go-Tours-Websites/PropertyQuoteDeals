# GoHighLevel

Off unless both are set in `.env`:

    GHL_API_TOKEN=     # Private Integration Token
    GHL_LOCATION_ID=

The token needs contacts read/write, location custom fields read/write and location read.

    php artisan config:clear
    php artisan ghl:test     # checks the connection
    php artisan ghl:setup    # creates the "PQD ..." custom fields and saves their IDs

Each enquiry is saved first, then a queued job upserts the contact by email with name, phone, tags (`website-enquiry` and the category) and the custom fields. The contact ID and status are stored. Three attempts are made; failures show on the dashboard and can be retried from the enquiry.

**Tested only with simulated API responses.** Run `ghl:test`, `ghl:setup` and one real enquiry once credentials exist.

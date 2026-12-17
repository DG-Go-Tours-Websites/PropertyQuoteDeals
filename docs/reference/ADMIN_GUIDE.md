# Admin guide

Sign in at `/admin` on the main site.

## First-time setup

1. **Settings:** phone, email, address, the address(es) that receive new enquiries, and the GTM ID.
2. **Partner companies:** add each company, the services it offers, and the date you checked it.
3. **Admin users:** give each person their own login. *Staff* can do everything except Settings and Users.

## Handling an enquiry

1. Open it from the dashboard or **Enquiries**.
2. Under **Send to companies**, tick up to 3 and press **Email the lead**. Nothing is sent to companies until you do this.
3. Update the status and add notes. Statuses: New, Contacted, Inspection Scheduled, Quoted, In Progress, Completed, Lost.

Filter by service, county, status or date, then **Export CSV**. Only administrators can delete an enquiry (use this for data erasure requests).

## Content

- **Services:** new ones are unpublished. Use **Preview**, then set Published. **Featured** lists a service first. Arrows change the order.
- **Service categories:** landing page text and form questions. Lists take one item per line, paired items are `Title | Text`.
- **Service areas:** publish only places you serve, with text specific to each one.
- **Testimonials:** genuine reviews only, with the source recorded.
- **Pages:** written in Markdown.
- **Media library:** stores optimised images. Service and category images are uploaded on their own edit screens.

## Adding another service line

Point the subdomain's DNS at the server, add a **Service category**, fill in the copy and form questions, then publish. No code change is needed. Only the green and yellow colours are available without a developer.

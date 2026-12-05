<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Donor Eligibility
    |--------------------------------------------------------------------------
    |
    | The minimum number of days that must elapse between two donations made
    | by the same donor. A donor is considered "eligible" once the number of
    | days since their last donation is greater than or equal to this value.
    |
    */

    'donation_gap_days' => env('BLOODLAGBE_DONATION_GAP_DAYS', 120),

    /*
    |--------------------------------------------------------------------------
    | Blood Groups
    |--------------------------------------------------------------------------
    |
    | The canonical list of supported blood groups, used by validation rules,
    | the seeder and the admin statistics chart.
    |
    */

    'blood_groups' => [
        'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-',
    ],

    /*
    |--------------------------------------------------------------------------
    | Urgency Levels
    |--------------------------------------------------------------------------
    |
    | Urgency levels understood by blood requests, ordered from least to most
    | urgent. The order is used to sort requests and to pick badge colours.
    |
    */

    'urgency_levels' => [
        'Normal',
        'Urgent',
        'Critical',
    ],

    /*
    |--------------------------------------------------------------------------
    | Request Statuses
    |--------------------------------------------------------------------------
    |
    | The lifecycle of a blood request. "Expired" is applied automatically by
    | the `requests:expire` scheduled command once the needed-by date passes.
    |
    */

    'statuses' => [
        'Pending',
        'Approved',
        'Fulfilled',
        'Cancelled',
        'Expired',
    ],

    /*
    |--------------------------------------------------------------------------
    | Request Expiry
    |--------------------------------------------------------------------------
    |
    | A request expires the day after its needed-by date. The scheduled
    | command runs hourly and flips any still-open request to "Expired".
    |
    */

    'expire_after_days' => env('BLOODLAGBE_EXPIRE_AFTER_DAYS', 1),

    /*
    |--------------------------------------------------------------------------
    | Contact Visibility
    |--------------------------------------------------------------------------
    |
    | Guests can never see a donor's phone number. Logged-in users can see it
    | once the donor has opted in through `phone_visible` and the request has
    | been accepted.
    |
    */

    'expose_phone_to_guests' => false,

    /*
    |--------------------------------------------------------------------------
    | Donor Approval
    |--------------------------------------------------------------------------
    |
    | When enabled, newly registered donors start as "pending" and must be
    | approved by an administrator before they appear in search results.
    |
    */

    'require_admin_approval' => env('BLOODLAGBE_REQUIRE_ADMIN_APPROVAL', false),

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Number of rows per page for paginated listings.
    |
    */

    'per_page' => 12,

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    |
    | Public contact information shown on the landing page and contact page.
    |
    */

    'contact' => [
        'phone' => env('BLOODLAGBE_CONTACT_PHONE', '+880 1700-000000'),
        'email' => env('BLOODLAGBE_CONTACT_EMAIL', 'hello@bloodlagbe.test'),
        'address' => 'Dhaka, Bangladesh',
    ],

];

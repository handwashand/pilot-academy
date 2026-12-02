<?php

/*
 * Names for the values a record can hold — publish status, attempt status,
 * question type, activity. Keys are the values stored in the database, so
 * they mirror in every language (see StudentSiteTranslationTest).
 */

return [
    'publish_status' => [
        'draft' => 'Draft',
        'published' => 'Published',
        'archived' => 'Archived',
    ],

    'attempt_status' => [
        'in_progress' => 'In progress',
        'passed' => 'Passed',
        'failed' => 'Failed',
        'expired' => 'Time expired',
    ],

    'question_type' => [
        'single' => 'Single choice',
        'multiple' => 'Multiple select',
    ],

    'activity' => [
        'login' => 'Logged in',
        'course_opened' => 'Opened course',
        'lesson_opened' => 'Opened lesson',
        'lesson_completed' => 'Completed lesson',
        'course_completed' => 'Completed course',
        'reminder_sent' => 'Sent a reminder',
        'case_study_opened' => 'Opened case study',
        'tutorial_opened' => 'Opened tutorial',
        'webinar_opened' => 'Opened webinar',
        'webinar_joined' => 'Joined webinar',
        'webinar_recording_opened' => 'Opened webinar recording',
    ],

    // Standalone names, for a select or a badge. The student site words these
    // inside a sentence instead ("For :audience", academy.common.audience).
    'audience' => [
        'all' => 'Everyone',
        'sales' => 'Sales',
        'technical' => 'Technical',
        'support' => 'Support',
    ],

    'role' => [
        'superadmin' => 'Superadmin',
        'admin' => 'Admin',
        'creator' => 'Creator',
        'learner' => 'Learner',
    ],

    'security_event' => [
        'failed_login' => 'Failed sign-in',
        'lockout' => 'Locked out',
        'tampered' => 'Tampered request',
        'expired' => 'Expired page',
        'throttled' => 'Too many requests',
    ],

    'certificate' => [
        'valid' => 'Valid',
        'revoked' => 'Revoked',
    ],

    'color_tag' => [
        'red' => 'Red',
        'yellow' => 'Yellow',
        'blue' => 'Blue',
    ],

    'cover_pattern' => [
        'dots' => 'Dots',
        'grid' => 'Grid',
        'diagonal' => 'Diagonal lines',
        'waves' => 'Waves',
        'hexagons' => 'Hexagons',
        'chevrons' => 'Chevrons',
        'route' => 'Route',
        'contour' => 'Map contours',
        'radar' => 'GPS signal',
        'pins' => 'Map pins',
        'transit' => 'Transit lines',
        'pulse' => 'Telemetry pulse',
        'circuit' => 'Circuit',
        'cubes' => 'Cargo boxes',
        'fields' => 'Fields',
        'snow' => 'Snowflakes',
        'drops' => 'Fuel drops',
        'tread' => 'Tyre tread',
    ],

    'cover_color' => [
        'pilot' => 'Pilot blue',
        'amber' => 'Amber',
        'teal' => 'Teal',
        'green' => 'Green',
        'violet' => 'Violet',
        'slate' => 'Slate',
    ],
];

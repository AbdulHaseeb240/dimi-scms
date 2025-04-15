<?php

//DB Tables
const CITY_TABLE = 'cities';
const SOCIETY_TABLE = 'societies';
const USER_TABLE = 'users';
const TRANSACTION_TABLE = 'transactions';
const SESSION_TABLE = 'survey_sessions';
const USER_PROFILE_TABLE = 'user_profiles';
const ATTACHMENT_TABLE = 'attachments';


// USER ROLE // user_role
const ROLE_SUPER_ADMIN = 1;
const ROLE_PROVINCE    = 2;
const ROLE_DIVISION    = 3;
const ROLE_CITY        = 4;
const ROLE_ENTRY       = 5;
const ROLE_COUNTRY     = 6;
const ROLE_DISTRICT    = 7;
const ROLE_TEHSIL      = 8;

// KPIS Software Hierarchy Levels
const KPI_PROVINCE    = 35;
const KPI_DIVISION    = 36;
const KPI_DISTRICT    = 37;
const KPI_TEHSIL      = 45;

const ABAD = 1;
const UNDER_DEVELOPMENT = 2;

const GOVT = 1;
const _PRIVATE = 2;

const APPROVED = 1;
const UNDER_PROCESS = 2;

const ABAD_PERCENTAGE = 1;
const UD_PERCENTAGE = 2;

const DASHBOARD = 'ڈیش بورڈ';
const COUNTRY_ID = '4837';
const COUNTRY_TITLE = 'پاکستان';

const SIDEBAR = [
    'dashboard'         => 'ڈیش بورڈ',
    'session-create'    => 'سیشن فارم',
    'role'              => 'رول',
    'role-list'         => 'رول لسٹ',
    'role-create'       => 'رول فارم',
    'role-edit'         => 'رول ایڈٹ',
    'user'              => 'یوزر',
    'user-list'         => 'یوزر لسٹ',
    'user-create'       => 'یوزر فارم',
    'user-profile'      => 'یوزر پروفائل',
    'city'              => 'شہر',
    'city-list'         => 'شہر لسٹ',
    'city-create'       => 'شہر فارم',
    'society'           => 'سوسائٹی',
    'society-list'      => 'سوسائٹی لسٹ',
    'society-create'    => 'سوسائٹی فارم',
    'survey'            => 'سروے',
    'survey-list'       => 'سروے لسٹ',
    'survey-create'     => 'سروے فارم',
    'reports'           => 'رپورٹس',
    'report-view'       => 'مجموعی رپورٹ',
    'session-list'      => 'سیشن لسٹ',
    'transfer-society'  => 'ٹرانسفر سوسائٹی',
];

return [
    ABAD_PERCENTAGE => [
        1 => '5%-25%',
        2 => '26%-50%',
        3 => '51%-70%',
        4 => '71%-100%',
    ],
    UD_PERCENTAGE => [ // under development
        1 => '1%-10%',
        2 => '11%-50%',
        3 => '51%-100%',
    ],
    'DEPARTMENT_NAME' => [
        1 => 'گورنمنٹ',
        2 => 'کوآپریٹو',
        3 => 'اتھارٹی',
    ],
    'IS_GOVT' => [
        1 => 'سرکاری',
        2 => 'پرائیویٹ',
    ],
    'ROLE_LIST' => [
        ROLE_PROVINCE      => 'صوبائی ذمہ دار',
        ROLE_DIVISION      => 'ڈویژن ذمہ دار',
        ROLE_DISTRICT      => 'ڈسٹرکٹ ذمہ دار',
        ROLE_TEHSIL      => 'تحصیل/ٹاؤن ذمہ دار',
        ROLE_CITY          => 'شہر ذمہ دار',
        ROLE_ENTRY         => 'سروے انٹری ذمہ دار',
    ],
    'REPORT_ROLES' => [
        ROLE_COUNTRY       => 'ملک سطح',
        ROLE_PROVINCE      => 'صوبہ سطح',
        ROLE_DIVISION      => 'ڈویژن سطح',
        ROLE_DISTRICT      => 'ڈسٹرکٹ سطح',
        ROLE_TEHSIL        => 'تحصیل/ٹاؤن سطح',
        ROLE_CITY          => 'شہر سطح',
        ROLE_ENTRY         => 'سروے سطح',
    ],
];

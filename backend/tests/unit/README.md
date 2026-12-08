# Unit Testing – Beauty Center

## Introduction

For this part of the assignment, I used my previous
web application, Beauty Center. The unit tests focus
on business logic and input validation in the service layer.

## Tools

- PHP 8.2.12
- PHPUnit 10.5.67
- Visual Studio Code

## Test Structure

The unit tests are located in backend/tests/unit.

- ClientsServiceTest.php
- AppointmentsServiceTest.php
- ServicesServiceTest.php

Mock objects are used instead of real DAO objects.
This allows the tests to run without accessing or
changing the database.

## Unit Test Cases

| ID | Test Case | Result |
|---|---|---|
| UT-01 | Create a valid client | Pass |
| UT-02 | Empty first name | Pass |
| UT-03 | Empty last name | Pass |
| UT-04 | Empty first and last name | Pass |
| UT-05 | Invalid email | Pass |
| UT-06 | Empty email | Pass |
| UT-07 | Create appointment with valid date | Pass |
| UT-08 | Empty appointment date | Pass |
| UT-09 | Positive service price | Pass |
| UT-10 | Zero service price | Pass |
| UT-11 | Negative service price | Pass |

## Setup and Running Tests

Download PHPUnit 10 from the official PHPUnit website
and save it as phpunit.phar in a separate folder.

Run the following command from the project root.
Replace the PHPUnit path with your local path.

```powershell
php C:\Users\User\Documents\phpunit-tools\phpunit.phar backend/tests/unit
```

## Test Results

- Total tests: 11
- Passed: 11
- Failed: 0
- Assertions: 30
- Success rate: 100%
- Execution time: 0.007 seconds
- Memory usage: 24 MB
- Execution date: 08.12.2026

## Code Coverage and Limitations

The tests cover client name validation, email validation,
required appointment dates and service price validation.

Code coverage was not measured because Xdebug and PCOV
were not available in the PHP environment.

The 100% success rate means that all executed tests passed.
It does not mean that 100% of the application code is covered.

The tests do not cover database operations, API endpoints
or frontend functionality.

## Conclusion

All 11 unit tests passed successfully. The tests check
positive and negative scenarios without changing the
existing application code or database.
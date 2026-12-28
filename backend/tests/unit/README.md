# Unit Testing – Beauty Center

## Introduction

For this part of the assignment, I used my previous
web application, Beauty Center. The unit tests focus
on business logic and input validation in the service layer.

## Tools

- PHP 8.2.12 (local environment)
- PHP 8.2.37 (GitHub Actions)
- PHPUnit 10.5.67
- Visual Studio Code
- GitHub Actions
- Xdebug 3.5.3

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
| UT-07 | Create appointment with non-empty date | Pass |
| UT-08 | Empty appointment date | Pass |
| UT-09 | Positive service price | Pass |
| UT-10 | Zero service price | Pass |
| UT-11 | Negative service price | Pass |

## Setup and Running Tests

Download PHPUnit 10.5.67 from the official PHPUnit website
and save it as phpunit.phar in a separate folder.

Run the following command from the project root.
Replace the PHPUnit path with your local path.

```powershell
php C:\Users\User\Documents\phpunit-tools\phpunit.phar backend/tests/unit
```

## Local Test Results

- Total tests: 11
- Passed: 11
- Failed: 0
- Assertions: 30
- Success rate: 100%
- Execution time: 0.007 seconds
- Memory usage: 24 MB
- Execution date: 08.12.2026

## GitHub Actions

I used GitHub Actions to measure code coverage because
Xdebug was not available in my local PHP environment.

The workflow is located in:

.github/workflows/unit-coverage.yml

The workflow runs automatically when changes are pushed
to the m5 branch.

It uses PHP 8.2, PHPUnit and Xdebug to run the unit tests
and generate a code coverage report.

The following command is used:

```bash
phpunit --coverage-filter backend/rest/services --coverage-text backend/tests/unit
```

## GitHub Actions Test Results

- Total tests: 11
- Passed: 11
- Failed: 0
- Assertions: 30
- Success rate: 100%
- Execution time: 0.092 seconds
- Memory usage: 29.04 MB
- Execution date: 28.12.2026

[GitHub Actions execution results](https://github.com/amnazeba/beauty-center/actions/runs/52389303815)

## Code Coverage Results

Coverage was measured for the service layer located
in backend/rest/services.

| Metric | Covered | Total | Coverage |
|---|---:|---:|---:|
| Classes | 0 | 8 | 0.00% |
| Methods | 3 | 32 | 9.38% |
| Lines | 11 | 93 | 11.83% |

### Coverage by Service

| Service | Method Coverage | Line Coverage |
|---|---:|---:|
| AppointmentsService | 16.67% | 37.50% |
| ClientsService | 16.67% | 50.00% |
| ServicesService | 50.00% | 75.00% |

## Coverage Analysis and Limitations

The tests cover client name validation, email validation,
required appointment dates and service price validation.

The overall line coverage is 11.83% because I tested
selected methods from three service classes, while
coverage was measured for the entire service layer.

ServicesService has the highest line coverage at 75%.

The class coverage is 0% because none of the service
classes is fully covered by the tests.

The 100% success rate means that all executed tests passed.
It does not mean that 100% of the application code is covered.

Code coverage shows which parts of the code were executed
during testing, but it does not guarantee that the code
is free of bugs.

More tests could be added to cover the remaining service
methods and additional scenarios.

The tests do not cover database operations, API endpoints
or frontend functionality.

## Conclusion

All 11 unit tests passed successfully in both the local
environment and GitHub Actions.

The tests check positive and negative scenarios without
changing the existing application code or database.

Code coverage was successfully measured using Xdebug
through GitHub Actions.
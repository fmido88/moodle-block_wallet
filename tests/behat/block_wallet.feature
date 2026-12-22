@block @block_wallet
Feature: Wallet Balance block
  In order to follow and top up wallets
  As a user
  I need the Wallet Balance block to show the balance and the ways of charging a wallet

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Sam       | Student  | student1@example.com |
      | manager1 | Mona      | Manager  | manager1@example.com |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
    And the following "role assigns" exist:
      | user     | role    | contextlevel | reference |
      | manager1 | manager | System       |           |
    And the following config values are set as admin:
      | currency | EGP | enrol_wallet |
      | coupons  | 1   | enrol_wallet |
    And the following "blocks" exist:
      | blockname | contextlevel | reference | pagetypepattern | defaultregion |
      | wallet    | Course       | C1        | course-view-*   | side-pre      |
    And the following "enrol_wallet > balances" exist:
      | user     | balance |
      | student1 | 100     |

  Scenario: A student sees the balance in the block
    When I am on the "C1" "Course" page logged in as "student1"
    Then I should see "You have balance:" in the "Wallet Balance" "block"
    And I should see "100.00 EGP" in the "Wallet Balance" "block"
    And I should see "Using Coupons" in the "Wallet Balance" "block"
    And I should not see "Charging user's wallet" in the "Wallet Balance" "block"

  Scenario: A manager sees the charging form in the block
    When I am on the "C1" "Course" page logged in as "manager1"
    Then I should see "Charging user's wallet" in the "Wallet Balance" "block"
    And I should see "Operation" in the "Wallet Balance" "block"
    And I should see "View wallet coupons" in the "Wallet Balance" "block"
    And I should not see "Using Coupons" in the "Wallet Balance" "block"

  Scenario: A teacher changes the title of the block
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Tom       | Teacher  | teacher1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
    And I am on the "C1" "Course" page logged in as "teacher1"
    And I turn editing mode on
    When I configure the "Wallet Balance" block
    And I set the field "Block title" to "My money"
    And I press "Save changes"
    Then "My money" "block" should exist
    And "Wallet Balance" "block" should not exist

  Scenario: A student tops up the wallet with a coupon from the block
    Given the following "enrol_wallet > coupons" exist:
      | code    | type  | value |
      | TOPUP50 | fixed | 50    |
    And I am on the "C1" "Course" page logged in as "student1"
    When I set the field "coupon" to "TOPUP50"
    And I click on "Apply coupon" "button" in the "Wallet Balance" "block"
    Then I should see "Coupon code applied successfully"
    And I should see "150.00 EGP" in the "Wallet Balance" "block"

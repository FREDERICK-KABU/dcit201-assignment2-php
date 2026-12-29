DCIT 201 PROGRAMMING I

ASSIGNMENT 2: OBJECT-ORIENTED PROGRAMMING IN PHP



STUDENT NAME: Blemano Frederick Kabu

STUDENT ID: 22457215



PROJECT STRUCTURE



q1-encapsulation/

q2-inheritance/

q3-polymorphism/

q4-abstraction/



QUESTION 1: ENCAPSULATION

StudentRecord uses private properties to protect student information.

Validation is applied when setting names and adding scores.

The student ID is readonly and cannot be reassigned.



QUESTION 2: INHERITANCE

Product is the parent class.

FoodItem and ElectronicItem inherit from Product.

SmartPhone inherits from ElectronicItem.

Protected properties are accessible to subclasses, while private properties are not.

The assignment requires getSummary() to be final but also requires subclasses to override it. These requirements conflict in PHP. Therefore, getSummary() is not final so the required overrides can work.



QUESTION 3: POLYMORPHISM

PaymentMethod defines a common interface for payment classes.

MobileMoney, CardPayment, CashPayment and BankTransfer implement the interface.

The checkout function accepts any PaymentMethod implementation without checking its specific class.

The total fees for the four payment methods on GHS 200 transactions are GHS 10.50.



QUESTION 4: ABSTRACTION

Exportable defines the export contract.

Timestampable provides reusable timestamp functionality.

ReportExporter is an abstract class that provides the common export process.

CsvExporter and MarkdownExporter provide different output formats.

The reports are saved in the output folder.



HOW TO RUN



Run each question from the project root using:



php q1-encapsulation/index.php

php q2-inheritance/index.php

php q3-polymorphism/index.php

php q4-abstraction/index.php



AI USE DECLARATION



AI was used to only to  assist with explanations and debugging. The code was reviewed and tested as part of completing the assignment.


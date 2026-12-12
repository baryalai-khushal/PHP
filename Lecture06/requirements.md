# Lecture 06 requirements

Source: Lecture 06.pptx

## Slide 78: Lab01_StudentClass

- Create a Student class.
- Add id, name and email properties.
- Use a constructor.
- Add introduce() and getEmail() methods.
- Create at least three objects.
- Display their information.

## Slide 79: Lab02_BankAccount

- Create BankAccount.
- Make balance private.
- Implement deposit().
- Implement withdraw() with validation.
- Implement getBalance().
- Prevent invalid negative operations.

## Slide 80: Lab03_Inheritance

- Create Person as a parent class.
- Create Student and Teacher subclasses.
- Add shared properties to Person.
- Override role() in each child.
- Use parent:: in at least one method.

## Slide 81: Lab04_AbstractPayment

- Create abstract Payment class.
- Define abstract pay(float $amount).
- Create CashPayment.
- Create CardPayment.
- Implement different behavior.
- Test both implementations.

## Slide 82: Lab05_Polymorphism

- Create Notifier interface.
- Implement EmailNotifier.
- Implement SmsNotifier.
- Create a function accepting Notifier.
- Pass both implementations to the same function.
- Explain polymorphism.

## Slide 83: Lab06_Inventory

- Create Product class with private state.
- Use typed constructor parameters.
- Implement increaseStock() and decreaseStock().
- Prevent stock from becoming negative.
- Implement getInventoryValue().

## Slide 84: Lab07_TraitNamespace

- Create a Logger trait.
- Use it in two classes.
- Place classes inside an App namespace.
- Import classes using use.
- Organize files into logical folders.

## Slide 85: Lab08_OopForm

- Create an HTML student-registration form.
- Create a Student class.
- Validate submitted data.
- Instantiate Student only when data is valid.
- Display the object through methods rather than direct internal-property access.

## Slide 86: MiniProject_StudentManagement

- Create Student, Course and Enrollment classes.
- Use constructors and typed properties.
- Keep important state private.
- Use methods for controlled access.
- Create an interface such as Printable or Exportable.
- Use inheritance only where logically appropriate.
- Create multiple objects from form input.
- Store objects temporarily in an array during the request.
- Display student/course information in HTML.
- Apply validation before object creation.
- Organize classes into separate files/namespaces.
- Use Composer autoloading if available.

## Slide 93: Assignment

- Build an OOP-based Product Management application.
- Create Product with private id, name, price and stock.
- Use typed constructor parameters.
- Implement getters and controlled update methods.
- Prevent negative price/stock.
- Create an interface named Displayable with display().
- Implement Displayable in Product.
- Create DigitalProduct and PhysicalProduct subclasses if appropriate.
- Override one method to demonstrate polymorphism.
- Create a form to enter product data.
- Instantiate objects only after validation.
- Display products in an HTML table.
- Organize classes into separate files/namespaces.
- Submit source code, screenshots and a short class diagram.

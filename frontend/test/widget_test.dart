import 'package:flutter_test/flutter_test.dart';
import 'package:frontend/main.dart';

void main() {
  testWidgets('Employee Management app starts', (WidgetTester tester) async {
    await tester.pumpWidget(const EmployeeApp());

    expect(find.text('Employee Management'), findsOneWidget);
  });
}
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

void main() {
  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => CounterProvider()),
      ],
      child: const MyApp(),
    ),
  );
}

// --- 1. STATE MANAGEMENT PROVIDER ---
class CounterProvider with ChangeNotifier {
  int _counter = 0;
  int get counter => _counter;

  void increment() {
    _counter++;
    notifyListeners(); // infoin UI klo ada perubahan data
  }
}

// --- 2. MAIN APP ---
class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Pertemuan 13',
      theme: ThemeData(
        useMaterial3: true,
      ),
      home: const CounterPage(),
    );
  }
}

// --- 3. HALAMAN UTAMA ---
class CounterPage extends StatelessWidget {
  const CounterPage({super.key});

  // Fungsi untuk memunculkan notifikasi
  void _showNotification(BuildContext context, int value) {
    ScaffoldMessenger.of(context).clearSnackBars();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Counter Update', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
            Text('Nilai counter saat ini: $value'),
          ],
        ),
        backgroundColor: Colors.blueAccent,
        duration: const Duration(seconds: 2),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    // Mengambil data dari Provider
    final counterProvider = Provider.of<CounterProvider>(context);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Provider & Notifikasi', style: TextStyle(color: Colors.white)),
        backgroundColor: Colors.blueAccent,
        centerTitle: true,
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Text(
              'Nilai Counter Saat Ini:',
              style: TextStyle(fontSize: 20),
            ),
            Text(
              '${counterProvider.counter}',
              style: const TextStyle(fontSize: 80, fontWeight: FontWeight.bold),
            ),
          ],
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          // Nambah angka
          counterProvider.increment();
          // munculin notifikasi
          _showNotification(context, counterProvider.counter);
        },
        tooltip: 'Tambah',
        child: const Icon(Icons.add),
      ),
    );
  }
}
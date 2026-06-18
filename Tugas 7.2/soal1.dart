void main() {
  // Membuat List 2 dimensi kosong
  List<List<int>> array2D = [];

  // Baris 1: 4 bilangan kelipatan 6 berurutan mulai dari 6
  List<int> baris1 = [];
  for (int i = 1; i <= 4; i++) {
    baris1.add(i * 6);
  }
  array2D.add(baris1);

  // Baris 2: 5 bilangan ganjil berurutan mulai dari 3
  List<int> baris2 = [];
  int nilaiGanjil = 3;
  for (int i = 0; i < 5; i++) {
    baris2.add(nilaiGanjil);
    nilaiGanjil += 2;
  }
  array2D.add(baris2);

  // Baris 3: 6 bilangan pangkat tiga dari bilangan asli mulai dari 4
  List<int> baris3 = [];
  int nilaiPangkat = 4;
  for (int i = 0; i < 6; i++) {
    baris3.add(nilaiPangkat * nilaiPangkat * nilaiPangkat);
    nilaiPangkat++;
  }
  array2D.add(baris3);

  // Baris 4: 7 bilangan asli berurutan beda 7 mulai dari 3
  List<int> baris4 = [];
  int nilaiBedaTujuh = 3;
  for (int i = 0; i < 7; i++) {
    baris4.add(nilaiBedaTujuh);
    nilaiBedaTujuh += 7;
  }
  array2D.add(baris4);

  // Mencetak output sesuai format yang diminta
  print("Output akan menghasilkan:");
  print("Isi List:");
  for (var baris in array2D) {
    // join(" ") digunakan untuk mencetak isi list dipisah dengan spasi (tanpa kurung siku)
    print(baris.join(" ")); 
  }
}
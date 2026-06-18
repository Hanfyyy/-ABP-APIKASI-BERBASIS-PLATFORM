// Membuat fungsi untuk mencari FPB
int hitungFPB(int a, int b) {
  while (b != 0) {
    int sisa = a % b;
    a = b;
    b = sisa;
  }
  return a; // Nilai 'a' terakhir adalah FPB-nya
}

void main() {
  // Input nilai
  int bilangan1 = 12;
  int bilangan2 = 8;
  
  // Memanggil fungsi hitungFPB
  int hasilFPB = hitungFPB(bilangan1, bilangan2);

  // Mencetak output sesuai format di soal
  print("Contoh output:");
  print("Bilangan 1: $bilangan1");
  print("Bilangan 2: $bilangan2");
  print("FPB $bilangan1 dan $bilangan2 = $hasilFPB");
}
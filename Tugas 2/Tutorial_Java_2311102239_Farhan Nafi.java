import java.util.Scanner;

public class LatihanInformatika {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        
        System.out.println("=== Kalkulator Jumlah Bilangan Ganjil ===");
        System.out.print("Masukkan nilai MIN: ");
        int min = input.nextInt();
        
        System.out.print("Masukkan nilai MAX: ");
        int max = input.nextInt();
        
        int hasil = hitungGanjil(min, max);
        
        System.out.println("Hasil Penjumlahan Ganjil: " + hasil);
        
        input.close();
    }
    
    public static int hitungGanjil(int min, int max) {
        int total = 0;
        
        // Menggunakan FOR LOOP (Halaman 18)
        for (int i = min; i <= max; i++) {
            // Logika IF untuk cek ganjil (Halaman 17)
            if (i % 2 != 0) {
                total += i;
            }
        }
        return total;
    }
}
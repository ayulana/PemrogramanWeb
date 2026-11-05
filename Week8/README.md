# Bagian C - TCP Congestion Control (CUBIC vs Reno)

> [!NOTE]
> Skenario 3: loss 1%, delay 100 ms, rate limit 2 Mbps (tbf + netem) pada eth1 dan eth2 RhodesIsland. Algoritma diatur di **Laterano** (sender). Download `tes5M.bin`. Untuk parameter 4, 5, dan 9 gunakan capture **Columbia**; selain itu gunakan capture **Laterano**. Jangan klaim mengukur cwnd secara langsung dari grafik Time-Sequence / `bytes_in_flight`.
>
> *Scenario 3: 1% loss, 100 ms delay, 2 Mbps rate limit (tbf + netem) on eth1 and eth2 of RhodesIsland. The algorithm is set on **Laterano** (sender). Download `tes5M.bin`. For items 4, 5, and 9 use the **Columbia** capture; for the others use the **Laterano** capture. Do not claim to measure cwnd directly from the Time-Sequence graph / `bytes_in_flight`.*

## Problem C.1 - C.3

#### Soal C.1 - Setup Gangguan & Prediksi Kurva cwnd

> Tunjukkan konfigurasi `tc` (tbf + netem). Tuliskan prediksi bentuk kurva cwnd untuk Reno dan CUBIC sebelum melihat grafik.
>
> *Show the `tc` configuration (tbf + netem). Write your predicted cwnd curve shape for Reno and CUBIC before looking at the actual graphs.*

**Answer:**

Prediksi Reno  : setelah loss, cwnd turun tajam (terpotong setengah), lalu naik linear sekitar 1 MSS per RTT. Kurva membentuk pola gigi gergaji (sawtooth).
Prediksi CUBIC : setelah loss, cwnd turun lebih sedikit (sekitar 30%), lalu naik mendekati titik sebelum loss, lalu melambat di sekitar titik itu, lalu naik lagi lebih cepat. Sehingga, kurva lebih cepat kembali seperti semula daripada Reno.

<img width="504" height="223" alt="Screenshot 2026-11-05 140534" src="https://github.com/user-attachments/assets/185eef24-fb19-4d60-a4f2-5ec52cb5a871" />


#### Soal C.2 - Konfigurasi Algoritma Congestion Control
 
> Atur algoritma di Laterano (sender) lalu jalankan download `tes5M.bin` dari Columbia untuk masing-masing algoritma.
>
> *Set the algorithm on Laterano (sender), then download `tes5M.bin` from Columbia for each algorithm.*
 
| Langkah / *Step* | CUBIC | Reno |
| --- | --- | --- |
| Command di Laterano<br>*Command on Laterano* | `ip tcp_metrics flush`<br>`sysctl -w net.ipv4.tcp_no_metrics_save=1`<br>`sysctl -w net.ipv4.tcp_congestion_control=cubic`<br>`sysctl net.ipv4.tcp_congestion_control` | `sysctl -w net.ipv4.tcp_congestion_control=reno`<br>`ip tcp_metrics flush`<br>`sysctl net.ipv4.tcp_congestion_control` |
| Command di Columbia<br>*Command on Columbia* | `curl ... tes5M.bin` (sama seperti Skenario 1 dan 2 / *same as Scenarios 1 and 2*) | `curl ... tes5M.bin` (sama seperti CUBIC / *same as CUBIC*) |
| Screenshot | <img width="959" height="284" alt="image" src="https://github.com/user-attachments/assets/8cdc1d86-5b39-4056-9f50-3e8e49ad082d" />  <img width="362" height="30" alt="image" src="https://github.com/user-attachments/assets/8b38cfae-65d1-4201-8717-fee18ba7b80f" /> | <img width="452" height="67" alt="image" src="https://github.com/user-attachments/assets/550dd033-848b-40cf-87ed-55ec02519cc6" /> <img width="361" height="29" alt="image" src="https://github.com/user-attachments/assets/6253d372-66fa-4c80-b52d-8b86f5a17fef" /> |
 
#### Soal C.3 - Tabel Perbandingan CUBIC vs Reno
 
> Isi tabel berikut dengan hasil aktual untuk CUBIC dan Reno (nilai + screenshot), lalu tulis analisis singkat pada kolom catatan.
> Setiap sel kosong untuk CUBIC dan RENO pada tabel di bawah **wajib** berisi **nilai aktual** dan **screenshot** sebagai bukti, kecuali parameter nomor 1.
>
> *Fill in the following table with actual results for CUBIC and Reno (value + screenshot), then write a short analysis in the notes column.*
> *Every cell for CUBIC and RENO column in the table below **must** contain the **actual value** and a **screenshot** as evidence, except for parameter 1.*
 
| No | Parameter/Aspek | Field Wireshark / Command | CUBIC | Reno | Catatan analisis / *Analysis notes* |
| --- | --- | --- | --- | --- | --- |
| 1 | Prediksi vs aktual: bentuk kurva cwnd<br>*Predicted vs actual: cwnd curve shape* | Time - Sequence Graph | Di 5 detik awal grafik naik, kemudian melandai sekitar di detik 10. Kemudian, naik lagi hingga detik ke-56. <img width="531" height="293" alt="Screenshot 2026-11-05 143533" src="https://github.com/user-attachments/assets/fd9158b4-1760-4a12-b946-dbcd08fa4e7d" />| put your answer <img width="538" height="316" alt="Screenshot 2026-11-05 144123" src="https://github.com/user-attachments/assets/57302d27-0d37-4d3e-a53a-f62aa86581ae" />| Grafik dengan dugaan awal sedikit berbeda. Di awal transfer cubic lebih cepat naik |
| 2 | RTT rata-rata (ms)<br>*Average RTT (ms)* | `tcp.analysis.ack_rtt` | | | RTT stabil menunjukkan congestion control yang efisien.<br>*A stable RTT indicates efficient congestion control.* |
| 3 | RTT maksimum (ms)<br>*Maximum RTT (ms)* | `tcp.analysis.ack_rtt` | | | RTT tinggi mengindikasikan queue buildup pada jalur.<br>*A high RTT indicates queue buildup along the path.* |
| 4 | Throughput (B/s) (Columbia)<br>*Throughput (B/s) (Columbia)* | `curl -w` (`speed_download`) | | | |
| 5 | Waktu transfer total (s) (Columbia)<br>*Total transfer time (s) (Columbia)* | `curl -w` (`time_total`) | | | |
| 6 | Jumlah retransmisi<br>*Number of retransmissions* | `tcp.analysis.retransmission` | | | Retransmisi yang banyak mengindikasikan algoritma bersifat loss-based.<br>*Many retransmissions indicate a loss-based algorithm.* |
| 7 | Jumlah duplicate ACK<br>*Number of duplicate ACKs* | `tcp.analysis.duplicate_ack` | | | Indikasi segmen yang sempat hilang di tengah transfer.<br>*An indication of segments lost during the transfer.* |
| 8 | Pola congestion window (awal - akhir)<br>*Congestion window pattern (start - end)* | `tcp.analysis.bytes_in_flight` | | | Amati pertumbuhan dan stabilitas pada grafik Time - Sequence.<br>*Observe growth and stability in the Time - Sequence graph.* |
| 9 | Nilai receive window rata-rata (Columbia)<br>*Average receive window value (Columbia)* | `tcp.window_size_value` | | | Menunjukkan kapasitas buffer di sisi penerima.<br>*Shows the buffer capacity on the receiver side.* |
| 10 | Stabilitas throughput (grafik)<br>*Throughput stability (graph)* | Throughput Graph | | | Apakah throughput cenderung konstan atau berfluktuasi.<br>*Whether throughput tends to stay constant or fluctuate.* |


#### C.3 - Pertanyaan Analisis / Refleksi

> 1. Algoritma mana yang memberikan throughput lebih tinggi pada kondisi jaringan ini? Mengapa demikian?
>    *Which algorithm provides higher throughput under these network conditions? Why?*
>
> 2. Apakah ada hubungan antara jumlah retransmisi dan jenis algoritma congestion control yang digunakan?
>    *Is there a relationship between the number of retransmissions and the congestion control algorithm used?*
>
> 3. Apa perbedaan bentuk kurva congestion window antara Reno dan Cubic pada grafik Time-Sequence (Stevens)?
>    *How do the congestion window curves of Reno and Cubic differ in the Time-Sequence (Stevens) graph?*
>
> 4. Algoritma mana yang paling sensitif terhadap RTT tinggi?
>    *Which algorithm is most sensitive to high RTT?*
>
> 5. Algoritma mana yang lebih efisien pada jaringan dengan latency tinggi seperti pada skenario ini? Jelaskan.
>    *Which algorithm is more efficient on a network with high latency, as in this scenario? Explain.*

**Answer:**

```
put your answer here
```

---


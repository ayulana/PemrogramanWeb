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
| 1 | Prediksi vs aktual: bentuk kurva cwnd<br>*Predicted vs actual: cwnd curve shape* | Time - Sequence Graph | Kurva ini menunjukkan pertumbuhan sequence number yang bersifat non-linear. Kenaikan kurva mengalami perubahan kemiringan karena ada bagian yang lebih landai dan bagian yang meningkat lebih cepat. <img width="531" height="293" alt="Screenshot 2026-11-05 143533" src="https://github.com/user-attachments/assets/fd9158b4-1760-4a12-b946-dbcd08fa4e7d" />| Kurva TCP Reno menunjukkan pertumbuhan sequence number yang relatif linear dan stabil sepanjang pengiriman data. <img width="538" height="316" alt="Screenshot 2026-11-05 144123" src="https://github.com/user-attachments/assets/57302d27-0d37-4d3e-a53a-f62aa86581ae" /> | Cocokkan dugaan awal dengan bentuk kurva aktual; jelaskan bila berbeda. |
| 2 | RTT rata-rata (ms)<br>*Average RTT (ms)* | `tcp.analysis.ack_rtt` | 224.987174018126 ms <img width="521" height="287" alt="Screenshot 2026-11-05 161640" src="https://github.com/user-attachments/assets/9d8ea9f7-26b7-4be5-8e59-79c73af81497" /> | 209.186091018686 ms <img width="525" height="286" alt="Screenshot 2026-11-05 161703" src="https://github.com/user-attachments/assets/cb4bb7b1-ddda-4d0e-88c0-06a8e73f57ac" /> | RTT stabil menunjukkan congestion control yang efisien.<br>*A stable RTT indicates efficient congestion control.* |
| 3 | RTT maksimum (ms)<br>*Maximum RTT (ms)* | `tcp.analysis.ack_rtt` | 993.521 ms | 569.093 ms | RTT tinggi mengindikasikan queue buildup pada jalur.<br>*A high RTT indicates queue buildup along the path.* |
| 4 | Throughput (B/s) (Columbia)<br>*Throughput (B/s) (Columbia)* | `curl -w` (`speed_download`) | 90226B/s | 82050B/s | Nilai speed_download (byte/detik). |
| 5 | Waktu transfer total (s) (Columbia)<br>*Total transfer time (s) (Columbia)* | `curl -w` (`time_total`) | 55.416189s | 60.937901s | Nilai time_total dari curl. |
| 6 | Jumlah retransmisi<br>*Number of retransmissions* | `tcp.analysis.retransmission` | 43 <img width="479" height="503" alt="Screenshot 2026-11-05 153800" src="https://github.com/user-attachments/assets/0407d39a-989c-4061-b928-394f91925934" /> | 37 <img width="473" height="503" alt="Screenshot 2026-11-05 153847" src="https://github.com/user-attachments/assets/51b4e337-a87a-46c6-a343-ad653e904fb2" /> | Retransmisi yang banyak mengindikasikan algoritma bersifat loss-based.<br>*Many retransmissions indicate a loss-based algorithm.* |
| 7 | Jumlah duplicate ACK<br>*Number of duplicate ACKs* | `tcp.analysis.duplicate_ack` | 576 <img width="478" height="504" alt="Screenshot 2026-11-05 154005" src="https://github.com/user-attachments/assets/0edd4455-52ee-4820-aa79-2b0f95bdf988" /> | 426 <img width="478" height="505" alt="Screenshot 2026-11-05 153938" src="https://github.com/user-attachments/assets/a1f7fe80-bb26-4b9c-9a36-8ba4a5cef253" /> | Indikasi segmen yang sempat hilang di tengah transfer.<br>*An indication of segments lost during the transfer.* |
| 8 | Pola congestion window (awal - akhir)<br>*Congestion window pattern (start - end)* | `tcp.analysis.bytes_in_flight` | <img width="538" height="324" alt="Screenshot 2026-11-05 154609" src="https://github.com/user-attachments/assets/caec56fa-1724-4992-a41d-dc67ff654bd7" /> | <img width="957" height="416" alt="Screenshot 2026-11-05 154522" src="https://github.com/user-attachments/assets/9d1969f9-6816-40d3-b51b-fe658fd2288a" /> | Amati pertumbuhan dan stabilitas pada grafik Time - Sequence.<br>*Observe growth and stability in the Time - Sequence graph.* |
| 9 | Nilai receive window rata-rata (Columbia)<br>*Average receive window value (Columbia)* | `tcp.window_size_value` | 2525.33134746802 bytes | 2054.82593856655 bytes | Menunjukkan kapasitas buffer di sisi penerima.<br>*Shows the buffer capacity on the receiver side.* |
| 10 | Stabilitas throughput (grafik)<br>*Throughput stability (graph)* | Throughput Graph | Pada detik detik awal cenderung turun dan setelahnya berfluktuasi <img width="532" height="284" alt="Screenshot 2026-11-05 161152" src="https://github.com/user-attachments/assets/5d8e0465-3d5f-430e-a2d2-74780c6f20c9" /> | Cenderung berfluktuasi <img width="950" height="387" alt="Screenshot 2026-11-05 161231" src="https://github.com/user-attachments/assets/f728f7e2-af2d-4b25-89a1-b22ffc857588" /> | Apakah throughput cenderung konstan atau berfluktuasi.<br>*Whether throughput tends to stay constant or fluctuate.* |


#### C.3 - Pertanyaan Analisis / Refleksi

> 1. Algoritma mana yang memberikan throughput lebih tinggi pada kondisi jaringan ini? Mengapa demikian?
>    *Which algorithm provides higher throughput under these network conditions? Why?*

CUBIC cenderung memberikan throughput lebih tinggi dibandingkan Reno pada jaringan dengan latency tinggi. Hal ini dikarenakan CUBIC menggunakan fungsi kubik dalam meningkatkan congestion window, sehingga pertumbuhannya tidak terlalu bergantung pada RTT seperti Reno. Jadi, CUBIC dapat memanfaatkan kapasitas jaringan dengan lebih baik.

> 2. Apakah ada hubungan antara jumlah retransmisi dan jenis algoritma congestion control yang digunakan?
>    *Is there a relationship between the number of retransmissions and the congestion control algorithm used?*

Ada, tetapi jumlah retransmisi bukan hanya ditentukan algoritma congestion control. Reno dan CUBIC sama-sama menggunakan mekanisme yang merespons packet loss. Perbedaan cara keduanya mengatur congestion window dapat mempengaruhi frekuensi terjadinya loss dan retransmisi. Tetapi jumlah retransmisi juga dipengaruhi oleh kondisi jaringan dan waktu pengujian.

> 3. Apa perbedaan bentuk kurva congestion window antara Reno dan Cubic pada grafik Time-Sequence (Stevens)?
>    *How do the congestion window curves of Reno and Cubic differ in the Time-Sequence (Stevens) graph?*

Reno memiliki pola pertumbuhan congestion window yang cenderung linear setelah mengalami penurunan akibat packet loss. Sementara itu, CUBIC memiliki pola pertumbuhan yang lebih cepat dan kemudian melambat ketika mendekati ukuran congestion window maksimum sebelumnya. Hal ini menggambarkan karakteristik algoritma ketika meningkatkan kecepatan pengiriman data.

> 4. Algoritma mana yang paling sensitif terhadap RTT tinggi?
>    *Which algorithm is most sensitive to high RTT?*

Reno cenderung lebih sensitif terhadap RTT tinggi. Hal ini dikarenakan pertumbuhan congestion window Reno menggunakan mekanisme additive increase yang dipengaruhi oleh (RTT). Ketika RTT semakin tinggi, proses peningkatan congestion window akan lebih lambat. Sedangkan, CUBIC menggunakan fungsi kubik sehingga pertumbuhan congestion window tidak terlalu bergantung dengan RTT.

> 5. Algoritma mana yang lebih efisien pada jaringan dengan latency tinggi seperti pada skenario ini? Jelaskan.
>    *Which algorithm is more efficient on a network with high latency, as in this scenario? Explain.*

CUBIC secara teori lebih efisien digunakan pada jaringan dengan latency tinggi dibandingkan Reno. CUBIC dapat meningkatkan congestion window lebih cepat dan memanfaatkan bandwidth yang tersedia dengan lebih baik. Sedangkan, Reno cenderung mengalami pertumbuhan congestion window yang lebih lambat karana mekanisme peningkatannya dipengaruhi RTT. Meski begitu, di skenario ini terdapat pembatasan rate sebesar 2 Mbps dan packet loss 1%, sehingga perbedaan performa algoritma tersebut lebih kecil.

---


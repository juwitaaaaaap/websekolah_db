<x-navbar />
<style>


/* warna background sesuai border */
.border-warning:hover {
  background-color: #fff3cd;
  transition: 0.3s ease-in-out;
  transform: scale(1.05); /* kuning muda */
}
.border-success:hover {
  background-color: #d4edda;
  transition: 0.3s ease-in-out;
  transform: scale(1.05); /* hijau muda */
}
.border-danger:hover {
  background-color: #f8d7da;
  transition: 0.3s ease-in-out;
  transform: scale(1.05); /* merah muda */
}
.border-primary:hover {
  background-color: #cce5ff;
  transition: 0.3s ease-in-out;
  transform: scale(1.05); /* biru muda */
}
.border-dark:hover {
  background-color: #e2e3e5;
  transition: 0.3s ease-in-out;
  transform: scale(1.05); /* abu muda */
}
</style>
        <!-- sejarah -->
        <div class="container">
        <div class="row">
            @foreach ($data as $profil)
                
            
            <div class="col-12 my-3">
                <div class="card">
                    <div class=" card-header bg-warning text-center fw-bold"> SEJARAH SMKN 4 TASIKMALAYA</div>
                        <div class=" card-body">
                            <p class="text-start" style="font-size: medium;">Sejalan dengan Program Pemerintah dibidang pendidikan Menengah Kejuruan pada saat itu yakni pemerataan akses ditambah pula dengan banyaknya keinginan masyarakat yang mengharapkan adanya SMK Negeri di daerah Kecamatan Purbaratu Kota Tasikmalaya, terutama untuk menampung tamatan dari SLTP yang ingin melanjutkan ke SMK maka beberapa tokoh masyarakat, unsur pejabat pemerintah di Kecamatan Purbaratu Kota Tasikmalaya mengusulkan kepada pemerintah Kota Tasikmalaya dan Pemerintah Provinsi Jawa Barat, agar berdirinya SMK Negeri di Kecamatan Purbaratu Kota Tasikmalaya.</p>
          <p class="text-start" style="font-size: medium;">Setelah melalui perjuangan yang sangat panjang dari berbagai pihak khususnya Disdik Kota Tasikmalaya dan pihak-pihak terkait lainnya sesuai prosedur dan ketentuan yang berlaku pada waktu itu dengan mengucapkan syukur Alhamdulillah akhirnya pada tahun pelajaran 2010/2011 SMK Negeri 4 Tasikmalaya mulai berdiri, pada awalnya membuka Kompetensi Keahlian Teknik Komputer dan Jaringan dengan pendaftar peserta Didik Baru pada waktu itu berjumlah 44 orang. Pada awalnya tempat belajar menumpang di SMP Negeri 17 Kota Tasikmalaya, dan sekolah induknya adalah SMK Negeri 2 Kota Tasikmalaya, Untuk Tenaga pendidik dan Tenaga Kependidikan masih dibantu sepenuhnya oleh kedua sekolah tersebut.</p>
          <p class="text-start" style="font-size: medium;"> Pada tahun 2012 keluarlah surat Izin Pendirian berdasarkan keputusan kepala Badan Pelayanan Perizinan Terpadu Kota Tasikmalaya No. 420/9/SK-BPPT/2012 Tanggal 06 Februari 2012.</p>
                        </div>
                </div>
            <!-- tutup sejarah -->
            
            <!-- visi misi -->
                <div class="card mt-5">
                    <div class="card-header text-center bg-success fw-bold">VISI</div>
                        <div class="card-body text-center">
                        <p style="font-size: medium">MEWUJUDKAN LULUSAN YANG CERDAS, AKTIF, KOMPETITIF, ADAPTIF DAN PRODUKTIF BERLANDASKAN IMAN DAN TAQWA</p>
            <P>(CAKAP BERIMTAK )</P>
                        </div>
                    
                </div>
                
            
                <div class="card mt-5">
                    <div class="card-header text-center bg-danger fw-bold" >MISI</div>
                        <div class="card-body">
                            <p>1. Menyiapkan Sumber Daya Manusia yang cerdas dan kompeten baik hardskill maupun softskill.</p>
                            <p>2. Meningkatkan dan mengembangkan aktifitas serta kreatifitas seluruh warga sekolah dalam berbagai kegiatan positif.</p>
                            <p>3. Mewujudkan manajemen pengelolaan yang efektif, efesien, transparan, akuntabel dan layanan prima.</p>
                            <p>4. Menumbuhkan dan mengembangkan potensi dan kemampuan Sumber Daya Manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non akademik.</p>
                            <p>5. Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan Sumber Daya Manusia yang mampu menyesuaikan dengan perkembangan.</p>
                            <p>6. Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.</p>
                            <p>7. Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.</p>
                            <p>8. Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja (IDUKA) serta lembaga lainnya yang relevan.</p>
                            <p>9. Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari.</p>
                        </div>
                    
                </div>
            </div>
            @endforeach
            <!-- tutup visi misi -->

            <!-- identitas sekolah -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header text-center bg-primary fw-bold">Identitas Sekolah Menengah Kejuruan Negeri 4 Tasikmalaya</div>
                            <div class="card-body">
                                <table class="table">
                                    <th>a.</th>
                                    <th>Nama Sekolah</th>
                                    <th>:</th>
                                    <td>SMK Negeri 4 Tasikmalaya</td>
                                    <tr>
                                        <th>b.</th>
                                        <th>NPSN</th>
                                        <th>:</th>
                                        <td>20276063</td>
                                    </tr>
                                    <tr>
                                        <th>c.</th>
                                        <th>Nomor Statistik Sekolah</th>
                                        <th>:</th>
                                        <td>401327810004</td>
                                    </tr>
                                    <tr>
                                        <th>d.</th>
                                        <th>Alamat</th>
                                        <th>:</th>
                                        <td>Jl Depok RT 02 RW 05, Sukamenak, Purbaratu, Tasikmalaya, Jawa Barat</td>
                                    </tr>
                                    <tr>
                                        <th>e.</th>
                                        <th>Akreditasi</th>
                                        <th>:</th>
                                        <td>A</td>
                                    </tr>
                                    
                                </table>
                            </div>
                    </div>
                </div>
            </div>
            <!-- tutup identitas sekolah -->

            <!-- jurusan -->
            <div class="row justify-content-center text-center my-3" >
                <div class="col-12 text-center">
                    <h3 class="text tittle" style="font-weight: bold;">JURUSAN</h3>
                </div>
            <div class="row justify-content-center my-3">
                <div class="col-4">
                <div class="card shadow border border-warning">
                <div class="card-body card-img-top mx-auto d-blok"><img src="/img/dkv.jpg" alt="" style="width: 100px; height: 100px; object-fit: contain; border-radius: 10px; ">
                    <h5 class="text-title fw-bold">DKV</h5>
                    <p style="font-size: medium">Desain Komunikasi Visual</p>
                </div>
                </div>
            </div>
                <div class="col-4">
                <div class="card shadow border border-success">
                <div class="card-body card-img-top mx-auto d-blok"><img src="/img/pplg.png" alt="" style="width: 100px; height: 100px; object-fit: contain; border-radius: 10px; ">
                    <h5 class="text-title fw-bold" >PPLG</h5>
                    <p style="font-size: medium">Pengembangan Perangkat Lunak dan Gim</p>
                </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card shadow border border-danger">
                <div class="card-body card-img-top mx-auto d-blok"><img src="/img/tbsm.png" alt="" style="width: 100px; height: 100px; object-fit: contain; border-radius: 10px; ">
                    <h5 class="text-title fw-bold" >TBSM</h5>
                    <p style="font-size: medium">Teknik Bisnis Sepeda Motor</p>
                </div>
                </div>
            </div>
            </div>
            <div class="row justify-content-center text-center my-3">
                <div class="col-4">
                <div class="card shadow border border-primary">
                <div class="card-body card-img-top mx-auto d-blok"><img src="/img/tkjt.png" alt="" style="width: 100px; height: 100px; object-fit: contain; border-radius: 10px; ">
                    <h5 class="text-title fw-bold" >TJKT</h5>
                    <p style="font-size: medium">Teknik Jaringan Komputer dan Telekomunikasi</p>
                </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card shadow border border-dark">
                <div class="card-body card-img-top mx-auto d-blok"><img src="/img/toi.png" alt="" style="width: 100px; height: 100px; object-fit: contain; border-radius: 10px; ">
                    <h5 class="text-title fw-bold">TOI</h5>
                    <p style="font-size: medium" >Teknik Otomasi Industri</p><br>
                </div>
                </div>
            </div>
            </div>
        </div>
        <!-- tutup jurusan -->
        </div>
        </div>
        
        <x-footer />

    
</body>
</html>


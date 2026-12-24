<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_assign_ai
 * @category    string
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Tindakan';
$string['ai_response_language'] = 'Bahasa respons AI';
$string['ai_response_language_help'] = 'Pilih bahasa yang akan digunakan AI untuk merespons saat meninjau tugas ini.';
$string['aiconfigheader'] = 'Datacurso Tugas AI';
$string['aiprompt'] = 'Berikan instruksi ke AI';
$string['aiprompt_help'] = 'Instruksi tambahan yang dikirim ke AI melalui field "prompt".';
$string['aistatus'] = 'Status AI';
$string['aistatus_initial_help'] = 'Kirim kiriman ke AI untuk menghasilkan usulan.';
$string['aistatus_initial_short'] = 'Menunggu tinjauan AI';
$string['aistatus_pending_help'] = 'Usulan AI sudah siap. Buka detail untuk mengedit atau menyetujuinya. Jika komentar umpan balik tugas dinonaktifkan, gunakan Menilai.';
$string['aistatus_pending_short'] = 'Menunggu persetujuan';
$string['aistatus_processing_help'] = 'AI sedang memproses kiriman ini. Ini mungkin memerlukan waktu.';
$string['aistatus_queued_help'] = 'Kiriman ini telah dimasukkan ke antrean dan akan segera diproses.';
$string['aistatus_queued_short'] = 'dalam antrean';
$string['aistatus_waitinglimit_short'] = 'menunggu batas';
$string['aitaskdone'] = 'Pemrosesan AI selesai. Total kiriman yang diproses: {$a}';
$string['aitaskstart'] = 'Memproses kiriman AI untuk kursus: {$a}';
$string['aitaskuserqueued'] = 'Kiriman dalam antrean untuk pengguna dengan ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI saat ini dinonaktifkan untuk kursus ini.';
$string['altlogo'] = 'Logo Datacurso';
$string['approveall'] = 'Setujui semua';
$string['approveall_skipped'] = '{$a} tinjauan tidak disetujui karena AI tidak dapat membaca sebagian berkas terlampir. Buka satu per satu, baca berkasnya, lalu setujui sendiri. Jika komentar umpan balik tugas dinonaktifkan, gunakan Menilai.';
$string['approveall_unredacted'] = '{$a} tinjauan yang disetujui dibuat tanpa menyembunyikan nama siswa dari AI.';
$string['assign_ai:changestatus'] = 'Ubah status persetujuan AI';
$string['assign_ai:managetenantsettings'] = 'Kelola pengaturan Assign AI tenant';
$string['assign_ai:review'] = 'Tinjau saran AI untuk tugas';
$string['assign_ai:viewdetails'] = 'Lihat detail komentar AI';
$string['attemptnumber'] = 'Percobaan';
$string['autograde'] = 'Setujui otomatis umpan balik AI';
$string['autograde_help'] = 'Jika diaktifkan, nilai dan komentar yang dihasilkan AI diterapkan otomatis ke kiriman siswa tanpa perlu persetujuan manual.';
$string['autogradegrader'] = 'Penilai tercatat untuk persetujuan otomatis';
$string['autogradegrader_help'] = 'Pilih pengguna yang akan dicatat sebagai penilai setiap kali umpan balik AI disetujui otomatis. Hanya pengguna yang dapat menilai tugas di kursus ini yang ditampilkan.';
$string['autogradeheld_body'] = 'Nilai AI untuk tugas "{$a->assignment}" (siswa: {$a->student}) tidak diterbitkan. {$a->error}';
$string['autogradeheld_subject'] = 'Nilai AI menunggu tinjauan Anda: {$a}';
$string['backtocourse'] = 'Kembali ke kursus';
$string['backtoreview'] = 'Kembali ke tinjauan AI';
$string['confirm_approve_all'] = 'Setujui semua usulan AI yang saat ini menunggu dan terapkan nilainya/komentarnya ke siswa. Lanjutkan?';
$string['confirm_cancel_review'] = 'Batalkan tinjauan AI ini? Statusnya akan kembali menjadi tertunda agar Anda dapat mencobanya lagi.';
$string['confirm_review_all'] = 'Kirim semua kiriman yang ditandai "Menunggu tinjauan AI" ke AI dan mulai pemrosesan. Ini mungkin memerlukan beberapa menit. Lanjutkan?';
$string['current'] = 'Saat ini';
$string['defaultautograde'] = 'Setujui otomatis umpan balik AI secara default';
$string['defaultautograde_desc'] = 'Menentukan nilai default untuk tugas baru.';
$string['defaultdelayminutes'] = 'Waktu tunggu default (menit)';
$string['defaultdelayminutes_desc'] = 'Waktu tunggu default saat peninjauan tertunda diaktifkan.';
$string['defaultenableai'] = 'Aktifkan AI';
$string['defaultenableai_desc'] = 'Mengontrol ketersediaan AI secara global untuk tugas. Jika dinonaktifkan, AI dijeda untuk semua tugas tanpa mengubah konfigurasi yang tersimpan; saat diaktifkan kembali, setiap tugas berfungsi lagi dengan konfigurasi aslinya.';
$string['defaultprompt'] = 'Berikan instruksi ke AI secara default';
$string['defaultprompt_desc'] = 'Teks ini digunakan sebagai default dan dikirim pada field "prompt". Bisa dioverride per tugas.';
$string['defaultusedelay'] = 'Gunakan peninjauan tertunda secara default';
$string['defaultusedelay_desc'] = 'Menentukan apakah peninjauan tertunda aktif secara default pada tugas baru.';
$string['delayminutes'] = 'Waktu tunggu (menit)';
$string['delayminutes_help'] = 'Jumlah menit yang harus ditunggu setelah siswa memposting sebelum menjalankan peninjauan AI.';
$string['downloadlog'] = 'Unduh log';
$string['edited'] = 'Diedit';
$string['editgrade'] = 'Ubah nilai';
$string['editingtenant'] = 'Anda sedang mengedit konfigurasi global tenant: {$a}';
$string['email'] = 'Surel';
$string['enableai'] = 'Aktifkan AI';
$string['enableai_global_disabled_notice'] = 'Aktivasi AI untuk tugas ini tidak tersedia karena telah dinonaktifkan secara global oleh administrator.';
$string['enableai_help'] = 'Jika dinonaktifkan, opsi lain di bagian ini tidak ditampilkan untuk tugas ini.';
$string['error_advancedresponsemissing'] = 'Tugas ini dinilai dengan metode lanjutan ({$a}) tetapi respons AI tidak berisi data untuk metode tersebut. Nilai tidak diterapkan.';
$string['error_file_too_large'] = 'Berkas "{$a->file}" ({$a->size} MB) melebihi ukuran maksimum per berkas yang diizinkan untuk penilaian AI ({$a->limit} MB). Minta siswa untuk memperkecil ukurannya (misalnya, mengekspor PDF dengan kualitas lebih rendah) dan mengirimkannya kembali.';
$string['error_generic'] = 'Peninjauan AI gagal. Periksa log riwayat AI untuk detailnya.';
$string['error_guidemismatch'] = 'Respons AI tidak cocok dengan panduan penilaian tugas ini. Nilai tidak diterapkan. Kriteria yang tidak cocok: {$a}';
$string['error_inconsistent_evaluation'] = 'Evaluasi AI untuk kiriman ini tidak konsisten; tinjau secara manual.';
$string['error_needsreview_generic'] = 'AI tidak dapat menilai kiriman ini; tinjau secara manual.';
$string['error_payload_too_large'] = 'Berkas yang dikirim ({$a->total} MB) melebihi ukuran maksimum yang diizinkan untuk peninjauan AI ({$a->limit} MB). Minta siswa untuk memperkecil ukurannya.';
$string['error_processing_timeout'] = 'Pemrosesan melebihi batas waktu tanpa respons; silakan coba lagi.';
$string['error_rubricmismatch'] = 'Respons AI tidak cocok dengan rubrik tugas ini. Nilai tidak diterapkan. Kriteria yang tidak cocok: {$a}';
$string['error_service_payload_rejected'] = 'Layanan AI menolak berkas yang dikirim karena terlalu besar. Minta siswa untuk memperkecil ukurannya (misalnya, menurunkan kualitas gambar atau PDF) dan mengirimkannya kembali.';
$string['error_student_inactive'] = 'Siswa tidak lagi aktif dalam aktivitas ini (tidak terdaftar, atau pendaftaran maupun akunnya ditangguhkan), sehingga kiriman tidak dikirim ke AI.';
$string['error_unreadable_file'] = 'AI tidak dapat membaca berkas yang dikirim; tinjau secara manual.';
$string['errordigest_footer'] = 'Anda menerima pesan ini karena alamat Anda tercantum dalam pengaturan notifikasi kesalahan Assign AI.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: {$a->count} kiriman';
$string['errordigest_intro'] = 'Kesalahan peninjauan AI berikut perlu perhatian:';
$string['errordigest_kind_failed'] = 'Peninjauan AI gagal';
$string['errordigest_kind_filetoolarge'] = 'Sebuah berkas terlalu besar';
$string['errordigest_kind_inconsistent'] = 'Evaluasi AI tidak konsisten, perlu peninjauan manual';
$string['errordigest_kind_payloadtoolarge'] = 'Berkas yang dikirim terlalu besar';
$string['errordigest_kind_servicerejected'] = 'Layanan AI menolak berkas karena terlalu besar';
$string['errordigest_kind_unreadable'] = 'Berkas tidak dapat dibaca, perlu peninjauan manual';
$string['errordigest_more'] = '... dan {$a} kelompok lainnya yang akan dilaporkan pada ringkasan berikutnya.';
$string['errordigest_subject'] = '{$a->site}: {$a->count} kesalahan peninjauan AI perlu perhatian';
$string['errornotifyemails'] = 'Alamat surel notifikasi';
$string['errornotifyemails_desc'] = 'Satu alamat surel per baris (koma dan titik koma juga diterima), hingga 10. Setiap alamat menerima surelnya sendiri secara terpisah, sehingga alamat tidak saling terlihat. Ringkasan dikirim setiap 10 menit dan hanya bila ada kesalahan baru. Isinya hanya kursus, aktivitas, jenis kesalahan, jumlah kiriman yang terdampak, dan tautan ke riwayat AI.';
$string['errornotifyemails_invalid'] = 'Alamat berikut tidak valid: {$a}';
$string['errornotifyemails_toomany'] = 'Terlalu banyak alamat: maksimal {$a} diizinkan.';
$string['errornotifyenabled'] = 'Kirim ringkasan kesalahan AI melalui surel';
$string['errornotifyenabled_desc'] = 'Mengirim ringkasan kesalahan AI kepada administrator melalui surel, dikelompokkan berdasarkan kursus dan aktivitas, paling sering setiap 10 menit. Mencakup kegagalan final dan kiriman yang memerlukan peninjauan manual. Nama siswa, nama berkas, dan detail kesalahan tidak disertakan.';
$string['errorparsingguide'] = 'Kesalahan saat mengurai respons panduan penilaian: {$a}';
$string['errorparsingrubric'] = 'Kesalahan saat mengurai respons rubrik: {$a}';
$string['eventsubmissionsenttoai'] = 'Kiriman dikirim ke layanan AI';
$string['eventsubmissionsenttoai_desc'] = 'Pengguna dengan id \'{$a->userid}\' mengirim kiriman pengguna dengan id \'{$a->relateduserid}\' ke endpoint layanan AI \'{$a->endpoint}\' pada tugas dengan id modul kursus \'{$a->cmid}\'. Hasil: {$a->result}.';
$string['feedbackcomments'] = 'Komentar';
$string['feedbackcommentsfull'] = 'Komentar umpan balik';
$string['fullname'] = 'Nama lengkap';
$string['grade'] = 'Nilai';
$string['gradesuccess'] = 'Nilai berhasil dimasukkan';
$string['gradingfailed_body'] = 'Penilaian AI untuk tugas "{$a->assignment}" (siswa: {$a->student}) gagal dan percobaan ulang otomatis telah habis. Kesalahan terakhir: {$a->error}';
$string['gradingfailed_subject'] = 'Penilaian AI gagal: {$a}';
$string['invalidpendingrecord'] = 'Catatan AI tidak termasuk dalam tugas ini.';
$string['lastmodified'] = 'Terakhir diubah';
$string['limitwait_after'] = 'setelah {$a}';
$string['limitwait_body'] = 'Tinjauan AI untuk tugas "{$a->assignment}" mencapai batas permintaan AI. Pengumpulan yang tertunda tidak ditandai gagal: mereka menunggu dan dikirim ulang secara otomatis {$a->when}. Anda dapat melihatnya dengan status "menunggu batas" di halaman tinjauan.';
$string['limitwait_link'] = 'Buka halaman tinjauan';
$string['limitwait_status'] = 'Menunggu batas permintaan AI. Akan dicoba lagi secara otomatis {$a}.';
$string['limitwait_subject'] = 'Tinjauan AI ditunda: {$a}';
$string['log'] = 'Log';
$string['logdetails'] = 'Detail log AI';
$string['logerror'] = 'Kesalahan';
$string['logfailed'] = 'Gagal';
$string['logrubriccriterionbyid'] = 'cocok berdasarkan id ({$a})';
$string['logrubriccriterionbyname'] = 'cocok berdasarkan nama (id kriteria {$a})';
$string['logrubriccriterionnotmatched'] = 'TIDAK cocok';
$string['logrubricdiagfailed'] = 'Diagnostik pencocokan rubrik tidak dapat dibuat.';
$string['logrubricfailurereason'] = 'alasan: {$a}';
$string['logrubricinvalidjson'] = 'JSON rubrik yang tersimpan tidak valid:';
$string['logrubricjson'] = 'JSON rubrik (respons AI)';
$string['logrubriclevelbyid'] = 'id level {$a}';
$string['logrubriclevelbypoints'] = 'id level {$a} (cocok berdasarkan poin)';
$string['logrubriclevelnotmatched'] = 'level TIDAK cocok';
$string['logrubricmatchfailed'] = 'Pencocokan rubrik: GAGAL ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Pencocokan rubrik: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Mode pencocokan: lawas (rekaman tanpa id, disimpan oleh versi plugin atau layanan AI yang lebih lama)';
$string['logrubricmodestrict'] = 'Mode pencocokan: ketat (rekaman menyertakan id Moodle)';
$string['logrubricnodefinition'] = 'Tidak ada definisi rubrik yang tersedia untuk pencocokan; hanya JSON tersimpan yang ditampilkan.';
$string['logsuccess'] = 'Berhasil';
$string['manytasksreviewed'] = '{$a} tugas telah ditinjau';
$string['messageprovider:gradingfailed'] = 'Notifikasi kegagalan penilaian AI';
$string['missingtaskparams'] = 'Parameter tugas hilang. Pemrosesan batch AI tidak dapat dimulai.';
$string['modaltitle'] = 'Umpan Balik AI';
$string['namesnothidden_notice'] = 'Nama dan alamat email tidak dapat disembunyikan sebelum AI membaca pekerjaan ini. Periksa sendiri hasilnya sebelum menyetujui atau menilai.';
$string['nopermissiontochangestatus'] = 'Anda tidak memiliki izin untuk menyimpan atau menyetujui perubahan pada tinjauan AI. Anda hanya dapat melihat detailnya.';
$string['norecords'] = 'Tidak ada catatan ditemukan';
$string['nostatus'] = 'Tidak ada umpan balik';
$string['nosubmissions'] = 'Tidak ada kiriman yang ditemukan untuk diproses.';
$string['notasksfound'] = 'Tidak ada tugas untuk ditinjau';
$string['notenantselected'] = 'Tidak ada tenant yang dipilih. Gunakan pemilih tenant untuk memilih tenant yang akan dikonfigurasi. Sampai saat itu, nilai yang ditampilkan adalah nilai bawaan plugin dan tidak dapat disimpan.';
$string['onetaskreviewed'] = '1 tugas telah ditinjau';
$string['overredacted_notice'] = 'Layanan AI menyembunyikan bagian yang luar biasa besar dari pekerjaan ini saat melindungi nama siswa, sehingga hasilnya mungkin tidak mencerminkan apa yang ditulis. Baca sendiri kiriman sebelum menilai.';
$string['pluginname'] = 'Assignment AI';
$string['privacy:metadata:datacurso_ai'] = 'Data kiriman dikirim ke penyedia AI Datacurso untuk menghasilkan nilai dan umpan balik. Hanya bidang yang tercantum di sini yang keluar dari situs, dan pengidentifikasi dipseudonimkan atau diganti dengan nilai netral, kecuali nama siswa dikirim bersama teks atau berkas kiriman, hanya agar layanan dapat menyembunyikannya. Periode retensi dan lokasi penyimpanan data ini diatur oleh layanan AI Datacurso: Data Curso LLC memproses data ini atas nama situs, melalui Datacurso AI Provider. Layanan tidak menyimpan kiriman: layanan memprosesnya di memori dan meneruskannya ke model AI eksternal, yang penyimpanannya mengikuti ketentuannya sendiri. Yang disimpan dikaitkan dengan pseudonim yang dikirim bersama permintaan: penghitung batas hingga jendelanya berakhir, permintaan tanpa tanda tangan yang valid selama 90 hari, dan rincian pemakaian, yang kehilangan pseudonimnya setelah 90 hari dan dihapus setelah 400 hari. Datacurso AI Provider menghapus dan mengekspor catatan ini melalui API privasi Moodle. Buku kredit toko lisensi disimpan selama lisensi masih ada; akses atau penghapusannya diminta melalui dukungan Datacurso di https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'Definisi panduan penilaian (kriteria, deskripsi, dan skor maksimum), jika tugas menggunakannya.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'Petunjuk aktivitas yang ditulis oleh guru.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'Deskripsi tugas yang ditulis oleh guru.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Penanda netral ([ASSIGNMENT]) sebagai pengganti nama tugas.';
$string['privacy:metadata:datacurso_ai:course'] = 'Penanda netral ([COURSE]) sebagai pengganti nama kursus.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Nilai netral (0) sebagai pengganti id kursus.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Bahasa yang diminta untuk umpan balik.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'Nilai maksimum, atau jumlah poin skala.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'Petunjuk penilaian tambahan yang ditulis oleh guru untuk tugas.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Nama-nama siswa, dikirim bersama teks atau berkas kiriman dan hanya agar layanan menyembunyikannya di memori sebelum model AI membaca pekerjaan; nama itu tidak disimpan. Alamat email yang ditulis dalam teks juga disembunyikan. Nama yang terlihat pada gambar, halaman pindaian, audio, dan video, serta nama pengguna atau nomor identitas yang ditulis dalam teks, tidak disembunyikan.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'Definisi rubrik (kriteria dan tingkat), jika tugas menggunakannya.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Penanda ([STUDENT_NAME]) sebagai pengganti nama lengkap siswa.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'Teks daring dari kiriman.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Berkas yang dilampirkan pada kiriman, hanya jika siswa mengunggah berkas, dengan nama netral. Teks dalam PDF, dokumen pengolah kata, presentasi, dan berkas teks disamarkan; gambar, halaman hasil pindaian, gambar di dalam dokumen, audio, dan video tidak. Lembar kerja disamarkan dengan cara yang sama jika layanan dapat mengonversinya, dan jika tidak maka tidak dikirim; arsip dan berkas yang tidak dapat dibaca tidak dikirim ke model AI.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Nomor tenant Workplace yang lisensinya digunakan oleh permintaan. Koneksi Datacurso bersama (aiprovider_datacurso) menambahkannya ke permintaan; plugin ini tidak mengisinya.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Token samaran yang terbatas pada situs dan diturunkan dari pengidentifikasi peninjau (pengajar atau penilai); id pengguna Moodle tidak dikirim. Pemilik pseudonim ini adalah pengajar yang meminta peninjauan (atau penilai yang dikonfigurasi), bukan siswa; pengidentifikasi siswa hanya digunakan sebagai pilihan terakhir bila tidak ada keduanya.';
$string['privacy:metadata:local_assign_ai_config'] = 'Menyimpan konfigurasi AI per tugas.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'Tugas tempat konfigurasi ini berada.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Apakah nilai dan umpan balik yang dihasilkan AI diterapkan secara otomatis tanpa persetujuan pengajar.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'Jumlah menit yang ditunggu sebelum kiriman dikirim ke layanan AI.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Apakah peninjauan AI diaktifkan untuk tugas ini.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'Pengguna yang tercatat sebagai penilai untuk nilai yang diterapkan AI.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'Bahasa yang diminta untuk umpan balik yang dihasilkan AI.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'Instruksi penilaian tambahan yang ditulis pengajar dan dikirim ke layanan AI.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'Waktu konfigurasi dibuat.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'Waktu konfigurasi terakhir diubah.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Apakah pemrosesan AI atas kiriman ditunda.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'Pengguna yang terakhir mengubah konfigurasi.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Menyimpan umpan balik AI yang menunggu persetujuan.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Token unik untuk pelacakan persetujuan.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'Umpan balik panduan penilaian yang dihasilkan oleh AI.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'Tugas yang terkait dengan umpan balik AI ini.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'Nomor percobaan kiriman yang terkait dengan umpan balik AI ini.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'Kursus yang terkait dengan umpan balik ini.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Apakah evaluasi ini mencerminkan suntingan kiriman oleh siswa.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'Kesalahan yang dilaporkan saat pemrosesan AI gagal.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Waktu terakhir catatan ini disertakan dalam surel ringkasan kesalahan untuk administrator.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'Nilai yang diusulkan oleh AI.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'Pesan umpan balik yang dihasilkan oleh AI.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'Umpan balik rubrik yang dihasilkan oleh AI.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'Status persetujuan umpan balik.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'Percobaan kiriman yang menjadi dasar pembuatan umpan balik AI ini.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'Waktu modifikasi kiriman yang dicatat saat umpan balik AI ini dibuat.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'Judul umpan balik yang dihasilkan.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'Pengguna yang menerima umpan balik AI.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Mengantrekan tugas pemrosesan AI yang tertunda.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'Muatan tugas, yang mencakup pengidentifikasi pengguna dan modul kursus dari kiriman yang akan diproses.';
$string['processed'] = '{$a} kiriman berhasil diproses.';
$string['processing'] = 'Memproses';
$string['processingerror'] = 'Terjadi kesalahan saat memproses tinjauan AI.';
$string['promptdefaulttext'] = 'Jawablah dengan nada empatik dan memotivasi';
$string['providerupdaterequired'] = 'Assignment AI tidak tersedia saat ini. Silakan hubungi administrator situs.';
$string['providerupdaterequired_admin'] = 'Assignment AI memerlukan penyedia AI Datacurso (aiprovider_datacurso) 1.7.0 atau lebih baru. Versi yang terpasang lebih lama, sehingga Assignment AI dijeda sementara bagian lain situs tetap berjalan. Perbarui penyedia AI Datacurso untuk memasang dan menggunakan Assignment AI.';
$string['qualify'] = 'Menilai';
$string['queued'] = 'Semua kiriman telah dikirim ke antrean untuk ditinjau oleh AI. Akan segera diproses.';
$string['reloadpage'] = 'Muat ulang halaman untuk melihat hasil terbaru.';
$string['require_approval'] = 'Tinjau jawaban AI';
$string['retry'] = 'Coba lagi';
$string['retryallfailed'] = 'Coba lagi yang gagal';
$string['retryallqueued'] = '{$a} tinjauan yang gagal telah diantrekan ulang.';
$string['retryqueued'] = 'Tinjauan diantrekan ulang; akan segera diproses.';
$string['review'] = 'Tinjau';
$string['reviewaidisabled'] = 'Tinjauan AI dinonaktifkan untuk tugas ini.';
$string['reviewall'] = 'Tinjau semua';
$string['reviewcancelled'] = 'Tinjauan AI dibatalkan.';
$string['reviewhistory'] = 'Riwayat tinjauan AI';
$string['reviewnotsubmitted'] = 'Percobaan kiriman tidak dalam status terkirim, sehingga tidak dapat ditinjau oleh AI.';
$string['reviewwithai'] = 'Tinjauan dengan AI';
$string['rubricfailed'] = 'Gagal menyuntikkan rubrik setelah 20 percobaan';
$string['rubricmustarray'] = 'Respons rubrik harus berupa array.';
$string['rubricsuccess'] = 'Rubrik berhasil disuntikkan';
$string['save'] = 'Simpan';
$string['saveapprove'] = 'Simpan dan Setujui';
$string['skippedfiles_generic'] = 'AI tidak dapat membaca sebagian berkas terlampir dan tidak memperhitungkannya. Periksa sendiri berkas kiriman sebelum menilai.';
$string['skippedfiles_notice'] = 'AI tidak dapat membaca berkas ini dan tidak memperhitungkannya: {$a}. Periksa sendiri sebelum menilai.';
$string['status'] = 'Status';
$string['statusapprove'] = 'Disetujui';
$string['statuserror'] = 'Kesalahan';
$string['statuspending'] = 'Tertunda';
$string['statusrejected'] = 'Ditolak';
$string['statussuperseded'] = 'Digantikan (percobaan sebelumnya)';
$string['submission_draft'] = 'Draf';
$string['submission_new'] = 'Baru';
$string['submission_none'] = 'Tidak ada kiriman';
$string['submission_submitted'] = 'Dikirim';
$string['submittedfiles'] = 'Berkas dikirim';
$string['superseded'] = 'Digantikan';
$string['task_process_ai_queue'] = 'Proses antrean tertunda Assign AI';
$string['task_reap_stuck'] = 'Bersihkan kiriman AI yang macet';
$string['task_retry_failed'] = 'Coba lagi kiriman AI yang gagal';
$string['task_send_error_digest'] = 'Kirim ringkasan kesalahan AI';
$string['task_skipped_plugindisabled'] = 'Assignment AI dinonaktifkan di penyedia AI Datacurso; tugas dilewati.';
$string['task_skipped_providerupdaterequired'] = 'Assignment AI memerlukan penyedia AI Datacurso 1.7.0 atau lebih baru; tugas dilewati sampai penyedia diperbarui.';
$string['unexpectederror'] = 'Terjadi kesalahan tak terduga: {$a}';
$string['usedelay'] = 'Gunakan peninjauan tertunda';
$string['usedelay_help'] = 'Jika diaktifkan, peninjauan AI akan dijalankan setelah waktu tunggu yang dapat dikonfigurasi, bukan dijalankan segera.';
$string['validity'] = 'Keberlakuan';
$string['viewaifeedback'] = 'Lihat umpan balik AI';
$string['viewdetails'] = 'Lihat detail';
$string['viewlog'] = 'Lihat log';

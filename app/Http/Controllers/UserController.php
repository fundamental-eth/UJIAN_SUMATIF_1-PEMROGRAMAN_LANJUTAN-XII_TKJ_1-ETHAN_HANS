<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    private $students = [
        [
            'id' => 1,
            'username' => 'andi_183',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://www.its.ac.id/international/wp-content/uploads/sites/66/2019/03/IMG_0103.jpg',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.',
        ],
        [
            'id' => 2,
            'username' => 'bella_code',
            'nama' => 'Bella Arumsari',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Ngoding',
            'foto' => 'https://static.promediateknologi.id/crop/0x0:0x0/x/photo/p2/01/2023/07/25/President-Director-Alodokter-Suci-Arumsari-Dery-Ridwansah-2-2959952047.jpg',
            'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.',
        ],
        [
            'id' => 3,
            'username' => 'cika_dance',
            'nama' => 'Cika Ramadhani',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menari',
            'foto' => 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjolscdjtSyV1P8QQ2zLDQQCL5yceebwPuftaJVGO_t7MKsTnxe1JfQ4Q33MgO26RTEpsf7D8sJLsxvykxJmX8TAp0t8DeB6IrJsmeJp_L2fpvj1tTH0nO8Gr6-XB9rUiphlJAn9vUGc1PKXSqwpD6BGIac-vkKHTH1Q7IkZqhLPXzCz3uctRIquG0w/w1200-h630-p-k-no-nu/IMG_0510.jpeg',
            'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.',
        ],
        [
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => 'https://stu.aminef.or.id/uploads/2023/01/05/Dani_Saputra_Photo.jpg',
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.',
        ],
    ];

    public function index()
    {
        return view('students.index', ['students' => $this->students]);
    }

    public function show($id)
    {
        $student = collect($this->students)->firstWhere('id', $id);

        if (!$student) {
            abort(404, 'Siswa tidak ditemukan');
        }

        return view('students.show', ['student' => $student]);
    }
}
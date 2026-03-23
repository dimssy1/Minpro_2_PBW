<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Dimas Aji Mukti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/image/WhatsApp Image 2026-02-28 at 4.36.51 AM.jpeg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 5px solid #ffc107;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div id="app">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">{{ profile.name }}</a>
        </div>
    </nav>

    <header class="hero-section text-center text-white">
        <div class="container">
            <img :src="'assets/image/' + profile.profile_image" class="rounded-circle profile-img shadow">
            <h1 class="display-3 fw-bold">Halo, Saya <span class="text-warning">{{ profile.name }}</span></h1>
            <p class="lead">Mahasiswa & Basketball Player</p>
            <a href="#about" class="btn btn-warning btn-lg px-4 mt-3 rounded-pill">Lihat Profil</a>
        </div>
    </header>

    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">Tentang Saya</h2>
                    <p>Halo! Saya Dimas, seorang mahasiswa yang memiliki minat besar dalam pengembangan web dan olahraga. Saya percaya bahwa teamwork dan kepemimpinan adalah kunci sukses dalam setiap proyek.</p>
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">Skills</h2>
                    <div v-for="skill in skills" :key="skill.id" class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ skill.skill_name }}</span>
                            <span>{{ skill.level }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-warning" :style="{ width: skill.level + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="certificates" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-5">Sertifikasi</h2>
            <div class="row g-4">
                <div class="col-md-4" v-for="cert in certificates" :key="cert.id">
                    <div class="card h-100 border-0 shadow-sm">
                        <img :src="'assets/image/' + cert.image" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="fw-bold">{{ cert.title }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    const { createApp } = Vue
    createApp({
        data() {
            return {
                profile: {},
                skills: [],
                certificates: []
            }
        },
        mounted() {
            this.fetchData();
        },
        methods: {
            fetchData() {
                fetch('api.php')
                    .then(res => res.json())
                    .then(data => {
                        this.profile = data.profile;
                        this.skills = data.skills;
                        this.certificates = data.certificates;
                    })
                    .catch(err => console.error("Gagal ambil data:", err));
            }
        }
    }).mount('#app')
</script>

</body>
</html>
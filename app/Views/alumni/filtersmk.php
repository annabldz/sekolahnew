<style>
#carouselAlumni {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    animation: zoomBackground 20s infinite alternate ease-in-out;
    position: relative;
    overflow: hidden;
    min-height: 100%;
    z-index: 1;
}

#carouselAlumni::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.3);
    z-index: 1;
}
.carousel-item {
    display: none;
    justify-content: center;
    align-items: center;
    position: relative;
    width: 100%;
    height: 100vh; 
    transition: transform 0.6s ease-in-out;
}

.carousel-item.active,
.carousel-item-next,
.carousel-item-prev {
    display: flex !important;
}


.btn-edit-background {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 1001;
    background-color: rgba(255, 255, 255, 0.6);

    border: none;
    color: #333;
    font-weight: bold;
    padding: 10px 15px;
    border-radius: 50px;
    box-shadow: none;
    transition: all 0.3s ease;
}
.btn-edit-background:hover {
    background-color: #007bff;
    color: white;
}

.alumni-card {
background-color: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(5px);
    padding: 30px;
    border-radius: 0px;
    text-align: left;
    max-width: 100%;
    width: auto;
    height: auto;
    color: #000;
    box-shadow: none;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
 margin: 10px;
}

.alumni-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid white;
    margin-bottom: 15px;
}

.container-carousel {
    height: 100%;
    padding: 40px 0;
}

#carouselAlumni:fullscreen {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 100vw;
    z-index: 9999;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

body.fullscreen-mode {
    overflow: hidden;
}

body.fullscreen-mode .hide-in-fullscreen {
    display: none !important;
}

.carousel-control-prev,
.carousel-control-next {
    z-index: 10 !important;
}

.fullscreen-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999;
    pointer-events: none;
}
@media (min-width: 768px) {
.alumni-slide-content {
    display: flex;
    flex-direction: row;
    background: rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    padding: 30px;
    flex-wrap: wrap;
    max-width: 1000px;
    width: 90%;
    height: auto;
    box-shadow: none;
    position: relative;
    overflow: hidden;
    flex-wrap: nowrap;
    border: 3px solid #ccc;
}
}

.alumni-slide-overlay {
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2;
    width: 100%;
    height: 100%;
}
.alumni-photo img {
    width: 350px !important;
        height: 410px !important;
    object-fit: cover;
    border-radius: 20px;
    border: 3px solid #fff;
    box-shadow: none;
    margin-right: 30px;
    margin-top: 80px; 
    
}

.alumni-header {
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    text-align: center;
    z-index: 2;
    color: #000;
    font-weight: bold;
    padding-top: 10px;
    padding-bottom: 40px;
            margin-left: 400px;

}
.alumni-header h2 {
    font-size: 42px; 
    margin: 5px 0;
    font-weight: bold; 
    text-transform: uppercase; 
}

.alumni-header h3 {
    font-size: 36px; 
    margin: 5px 0;
    font-weight: bold; 
}
.school-logo {
    position: absolute;
    top: 10px;
    left: 30px;
    width: 250px;
    height: 150px;
    margin-left: 20px;
    object-fit: contain;
    z-index: 5;
}
.judul-pelepasan {
    text-align: center;
    font-weight: bold;
    font-size: 20px;
    margin-bottom: 10px;
    text-transform: uppercase;
}


.alumni-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: #000;
    flex: 1 1 100%;
    transition: all 0.5s ease;
    margin-top: 80px;
        text-align: center;
        min-width: 300px;
        max-width: 100%;
             flex-grow: 1;


}

.info-box {
    /* border: 2px solid #999; */
    border-radius: 10px;
    padding: 15px 20px; 
    margin-bottom: 20px;
    margin-left: auto;
    margin-right: auto;
    /* background-color: #fff; */
    width: auto; 

}

.info-box h4 {
    margin: 0;
    /* font-size: 75px; */
    font-size: 4.5rem;
        text-align: center;


}

.info-box p {
    margin: 5px 0 0;
    font-size: 18px;
        text-align: center;

}


body.fullscreen-mode .alumni-slide-content {
    display: flex;
    flex-direction: row;
    align-items: center;
    padding: 60px;
    max-width: 1300px;
    min-height: 500px;
}

body.fullscreen-mode .alumni-photo img {
    width: 100%;
    max-width: 400px;
    height: 200px;
    margin-top: 150px; 
        flex-shrink: 0;

}


body.fullscreen-mode .alumni-info {
    margin-left: 40px;
    margin-top: 150px;
    text-align: left;
     flex-grow: 1;
}

body.fullscreen-mode .alumni-info h2 {
    font-size: 85px;
         flex-grow: 1;

    
}

body.fullscreen-mode .alumni-info p {
    font-size: 35px;
         flex-grow: 1;

}
.carousel-inner {
    position: relative;
    width: 100%;
    overflow: hidden;
}
@media (max-width: 767.98px) {
    .alumni-slide-content {
        flex-direction: column;
        width: 95%;
        height: auto;
        padding: 20px;
        border: 2px solid #ccc;
    }

    .alumni-photo img {
        width: 150px;
        height: auto;
        margin: 20px auto 10px;
        display: block;
            object-fit: cover;
                flex-shrink: 0;


    }

    .alumni-info {
        margin: 20px 0 0;
        text-align: center;
        width: 100%;
             flex-grow: 1;

    }

    .info-box {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;

    }

    .info-box h4 {
    margin: 0;
    font-size: 50px;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1.2;
        text-align: center;

    text-transform: uppercase;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.info-box p {
    margin: 0px 0 0;
    font-size: 22px;
    font-weight: 500;
    color: #34495e;
        text-align: center;

}

    .alumni-header h2 {
        font-size: 20px;
        margin-left: 75px;
    }

    .alumni-header h3 {
        font-size: 18px;
                margin-left: 75px;

    }

    .school-logo {
        width: 100px;
        height: auto;
        top: 10px;
        right: 10px;
    }

    .btn-edit-background {
        padding: 8px 12px;
        font-size: 14px;
    }

    #carouselAlumni {
        background-position: center;
        background-size: cover;
    }

    body.fullscreen-mode .alumni-slide-content {
        flex-direction: column;
        padding: 20px;
        max-width: 100%;
        height: auto;
    }

    body.fullscreen-mode .alumni-photo img {
        width: 430px !important;
        height: 500px !important;
        margin-top: 80px !important;
            object-fit: cover;
                flex-shrink: 0;


    }

    body.fullscreen-mode .alumni-info {
        margin: 20px 0 0;
        text-align: center;
             flex-grow: 1;

    }

    body.fullscreen-mode .alumni-info h2 {
        font-size: 28px;
             flex-grow: 1;

    }

    body.fullscreen-mode .alumni-info p {
        font-size: 16px;
             flex-grow: 1;

    }
}
html {
    font-size: 16px;
}


@media (max-width: 767.98px) {
  body.fullscreen-mode .alumni-photo img {
      width: 300px !important;
      height: 300px !important;
      margin: 30px auto 10px !important;
      display: block;
      object-fit: cover;
          flex-shrink: 0;

  }
}
@media (min-width: 1200px) {
  .alumni-slide-content {
      max-width: 1200px;
  }
}
.alumni-text-info {
    background: transparent;
    padding: 0;
    margin-top: 20px;
    color: #fff; 
    text-align: center;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7); 
}


</style>

<div class="container mt-5">
    <h1 class="text-center mb-4">Data Alumni</h1>
    <div class="form-group">
    <label for="tahun_lulusan">Pilih Tahun Lulusan:</label>
    <select name="tahun" id="tahun_lulusan" class="form-control">
                <option value="">-- Semua Tahun --</option>
                <?php foreach ($tahun_lulusan as $tahun): ?>
                    <option value="<?= $tahun->tahun_lulusan ?>" <?= isset($_GET['tahun']) && $_GET['tahun'] == $tahun->tahun_lulusan ? 'selected' : '' ?>>
                        <?= $tahun->tahun_lulusan ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

    <?php
    $backgroundImage = '';
    if (!empty($background) && isset($background->background_file)) {
        $backgroundImage = base_url('assets_alumni/img/' . $background->background_file);
    }
    ?>

<div id="carouselAlumni" class="carousel slide" data-interval="false" style="background-image: url('<?= $backgroundImage ?>'); display: none;">
        <?php
$session = session();
if ($session->get('level') == '1' || $session->get('level') == '2' || $session->get('level') == '14'):
?>
        <button class="btn btn-edit-background hide-in-fullscreen" id="btnEditBackground">
    <i class="fa fa-edit"></i> Edit Background
</button>

<div id="contentArea">
    <?php endif; ?>
    <button class="btn btn-edit-background hide-in-fullscreen" id="toggleFullscreen" style="top: 70px;">
        <i class="fa fa-expand" id="fullscreenIcon"></i> <span id="fullscreenText">Fullscreen</span>
    </button>

    <div class="carousel-inner">
        <?php 
        $active = true;
        foreach ($alumni as $a): 
            if (isset($_GET['tahun']) && $_GET['tahun'] != '' && $a->tahun_lulusan != $_GET['tahun']) {
                continue;
            }
        ?>
        <div class="carousel-item <?= $active ? 'active' : '' ?>">
            <div class="container-carousel d-flex justify-content-center align-items-center">
                <div class="alumni-slide-overlay">
                    <div class="alumni-slide-content">
                        <img src="<?= base_url('assets_alumni/img/sph.png') ?>" alt="Logo Sekolah" class="school-logo">

                        <div class="alumni-header judul-pelepasan">
                            <h2 >PELEPASAN PESERTA DIDIK</h2>
                            <h2>SEKOLAH PERMATA HARAPAN</h2>
                            <h3>Tahun Ajaran <?= isset($_GET['tahun']) ? $_GET['tahun'] : '....' ?></h3>
                        </div>
                        <pre></pre>                        
                        <pre></pre>

                        <div class="alumni-photo">
                            <img src="<?= base_url('assets_alumni/img/' . $a->foto) ?>" alt="Foto Alumni">
                        </div>

                   </div>
                                <div class="alumni-text-info text-center">
    <h4><?= $a->nama_siswa ?></h4>
    <h4>NIS: <?= $a->nis ?></h4>
    <h4>Jurusan: <?= $a->nama_jurusan ?></h4>
</div>


 
                </div>
            </div>
        </div>
        <?php 
        $active = false;
        endforeach; 
        ?>
    </div>

    <a class="carousel-control-prev" href="#carouselAlumni" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Sebelumnya</span>
    </a>
    <a class="carousel-control-next" href="#carouselAlumni" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Selanjutnya</span>
    </a>
</div>
</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    const fullscreenBtn = document.getElementById('toggleFullscreen');
    const fullscreenText = document.getElementById('fullscreenText');
    const fullscreenIcon = document.getElementById('fullscreenIcon');
    const carousel = document.getElementById('carouselAlumni');

    function updateButton(isFullscreen) {
        if (isFullscreen) {
            fullscreenText.textContent = 'Exit Fullscreen';
            fullscreenIcon.classList.remove('fa-expand');
            fullscreenIcon.classList.add('fa-compress');
        } else {
            fullscreenText.textContent = 'Fullscreen';
            fullscreenIcon.classList.remove('fa-compress');
            fullscreenIcon.classList.add('fa-expand');
        }
    }

    fullscreenBtn.addEventListener('click', function () {
        if (!document.fullscreenElement) {
            carousel.requestFullscreen();
        } else {
            document.exitFullscreen();
        }
    });

    document.addEventListener('fullscreenchange', () => {
        const isFullscreen = !!document.fullscreenElement;
        document.body.classList.toggle('fullscreen-mode', isFullscreen);

        document.querySelectorAll('.alumni-slide-overlay').forEach(el => {
        el.classList.toggle('fullscreen-overlay', isFullscreen);
        });
        updateButton(isFullscreen);
    });
    $(document).ready(function() {
    $('#tahun_lulusan').on('change', function() {
        var tahun = $(this).val();
        $.ajax({
            url: "<?= base_url('alumni/filter/get_carousel_by_tahunsmk') ?>", 
            type: "GET",
            data: { tahun: tahun },
            beforeSend: function() {
                $('#carouselAlumni').fadeOut(200); 
            },
            success: function(response) {
                    $('#carouselAlumni').replaceWith(response); 
                    $('#carouselAlumni').fadeIn(200); 

                    // Tambahkan inisialisasi ulang carousel agar tidak autoplay
                    $('#carouselAlumni').carousel({
                        interval: false,
                        pause: true
                    });
                },
            error: function() {
                alert("Gagal mengambil data alumni.");
                $('#carouselAlumni').fadeIn();
            }
        });
    });
});
document.getElementById('btnEditBackground').addEventListener('click', function() {
    fetch('<?= isset($id) ? base_url("alumni/filter/edit_background/".$id) : "#" ?>')
    .then(response => response.text())
        .then(html => {
            console.log('Received HTML:', html);  // Debug untuk melihat respons
            document.getElementById('contentArea').innerHTML = html;  // Menyisipkan konten
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });
});
$('#formUpload').on('submit', function(e) {
    e.preventDefault(); 

    $.ajax({
        url: '<?= base_url("alumni/filter/savebackground") ?>',
        method: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(response) {
            try {
                let res = JSON.parse(response);
                if (res.status === 'success') {
                    window.location.href = res.redirect;
                } else {
                    alert("Upload gagal.");
                }
            } catch (e) {
                alert("Respon server tidak valid.");
                console.error(response);
            }
        },
        error: function(xhr, status, error) {
            alert("Terjadi kesalahan: " + error);
            console.error(xhr.responseText);
        }
    });
});


</script>

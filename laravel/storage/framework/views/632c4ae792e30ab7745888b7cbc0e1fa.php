
<?php $__env->startSection('css'); ?>
<!-- third party css -->
<link href="<?php echo e(asset('assets/libs/datatables/datatables.min.css')); ?>" rel="stylesheet" type="text/css" />
<!-- third party css end -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<!-- Start Content-->
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Documentos Setor: <?php echo e($sector->name); ?></li>
                    </ol>
                </div>
                <h4 class="page-title">Documentos Setor: <?php echo e($sector->name); ?></h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">                    
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Setor</th>
                                <th>Tipo</th>
                                <th>Público?</th>
                                <th>Autor</th>
                                <th>Arquivo</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($document->id); ?></td>
                                <td><?php echo e($document->title); ?></td>
                                <td><?php echo e($document->sector->name ?? '-'); ?></td>
                                <td>
                                    <?php if($document->type === 'link'): ?>
                                        Video
                                    <?php elseif($document->path): ?>
                                        Arquivo
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($document->is_public ? 'success' : 'secondary'); ?>">
                                        <?php echo e($document->is_public ? 'Sim' : 'Não'); ?>

                                    </span>
                                </td>
                                <td><?php echo e($document->user->name ?? '-'); ?></td>
                                <td>
                                    <?php if($document->type === 'link'): ?>
                                        <a href="#" 
                                            class="btn btn-sm btn-primary open-video-modal" 
                                            data-link="<?php echo e($document->link); ?>"
                                            data-document="<?php echo e($document->id); ?>"
                                            data-sector="<?php echo e($document->sector_id); ?>">
                                            Assistir
                                        </a>

                                    <?php elseif($document->path): ?>
                                        <a href="#" 
                                            class="btn btn-sm btn-primary open-file-modal" 
                                            data-file="<?php echo e(asset('storage/' . $document->path)); ?>"
                                            data-document="<?php echo e($document->id); ?>"
                                            data-sector="<?php echo e($document->sector_id); ?>">
                                            Visualizar
                                        </a>



                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
    <!-- end row-->
</div> <!-- container -->
<!-- Modal para vídeo -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="videoModalLabel">Visualizar Vídeo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="ratio ratio-16x9">
          <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btnRegistrarVisualizacaoVideo">
            Registrar Visualização
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Modal para Arquivo -->
<div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fileModalLabel">Visualizar Documento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" style="height: 80vh;">
        <div id="pdfContainer" style="width:100%; height:80vh; overflow:auto; background:#f5f5f5;"></div>
      </div>
      <div class="modal-footer">
        <!--
        <button type="button" class="btn btn-primary" id="btnRegistrarVisualizacaoArquivo">
            Registrar Visualização
        </button>-->
        <!--
        <a href="#" id="downloadFileBtn" class="btn btn-success" target="_blank">Baixar Arquivo</a>-->
      </div>
    </div>
  </div>
</div>


<div class="modal fade confirmacao" id="cameraModal" tabindex="-1" style="background-color: #000000ad!important;">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div class="alert alert-danger" role="alert">
            <h5 class="modal-title alert-heading">Confirmação de Identidade</h5>
            <p>Para fins de controle interno, é necessário confirmar sua identidade ao visualizar este documento. Tire uma foto utilizando a câmera do seu dispositivo e, em seguida, clique em <b>Confirmar Visualização</b> para registrar que o conteúdo foi acessado.</p>
        </div>
        
      </div>
      <div class="modal-body text-center">
        <video id="cameraVideo" width="100%" autoplay></video>
        <canvas id="cameraCanvas" class="d-none"></canvas>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onclick="tirarFotoVisualizacao()">📸 Tirar Foto</button>
        <button class="btn btn-success d-none" id="btnEnviarVisualizacao">Confirmar Visualização</button>
      </div>
    </div>
  </div>
</div>


<div id="loadingOverlay" style="
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    color: #fff;
    font-size: 20px;
    font-weight: 600;
">
    Aguarde... registrando visualização
</div>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
let currentDocumentId = null;
let currentSectorId = null;
let photoBase64 = null;
let autoOpenTimer = null;

/* ================= CAMERA ================= */

function abrirCamera(documentId, sectorId) {
    currentDocumentId = documentId;
    currentSectorId = sectorId;

    const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
    modal.show();

    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
        .then(stream => {
            document.getElementById('cameraVideo').srcObject = stream;
        })
        .catch(() => alert("Não foi possível acessar a câmera."));
}

function tirarFotoVisualizacao() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const context = canvas.getContext('2d');

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0);

    photoBase64 = canvas.toDataURL('image/png');
    document.getElementById('btnEnviarVisualizacao').classList.remove('d-none');
}

/* ================= ENVIO ================= */

document.getElementById('btnEnviarVisualizacao').addEventListener('click', function () {

    // Evita múltiplos cliques
    if (this.disabled) return;

    this.disabled = true;
    document.getElementById('loadingOverlay').style.display = 'flex';

    fetch("<?php echo e(route('documents.register.view')); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({
            document_id: currentDocumentId,
            sector_id: currentSectorId,
            photo_base64: photoBase64
        })
    })
    .then(res => res.json())
    .then(response => {

        if(response.success){
            const modalEl = document.getElementById('cameraModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();

            const video = document.getElementById('cameraVideo');
            if(video.srcObject){
                video.srcObject.getTracks().forEach(track => track.stop());
            }

            alert('Visualização registrada com sucesso!');
        } else {
            alert('Erro ao registrar visualização.');
        }

    })
    .catch(() => alert('Erro ao registrar visualização.'))
    .finally(() => {
        document.getElementById('loadingOverlay').style.display = 'none';
        document.getElementById('btnEnviarVisualizacao').disabled = false;
        document.getElementById('btnEnviarVisualizacao').classList.add('d-none');
    });

});


/* ================= CHECAR VISUALIZAÇÃO ================= */

function verificarVisualizacao(documentId, sectorId) {

    fetch(`/user/documentacao/check-view/${documentId}`)
        .then(res => res.json())
        .then(data => {
            if (!data.already_viewed) {
                autoOpenTimer = setTimeout(() => {
                    abrirCamera(documentId, sectorId);
                }, 5000);
            }
        });
}

/* ================= DOCUMENT READY ================= */

document.addEventListener('DOMContentLoaded', function () {

    /* -------- BOTÃO MANUAL DENTRO DO MODAL -------- */

    document.querySelectorAll('.open-file-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('btnRegistrarVisualizacaoArquivo').onclick = () =>
                abrirCamera(this.dataset.document, this.dataset.sector);
        });
    });

    document.querySelectorAll('.open-video-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('btnRegistrarVisualizacaoVideo').onclick = () =>
                abrirCamera(this.dataset.document, this.dataset.sector);
        });
    });

    /* ================= MODAL DE ARQUIVOS ================= */

    const fileButtons = document.querySelectorAll('.open-file-modal');
    const fileFrame = document.getElementById('fileFrame');
    const downloadBtn = document.getElementById('downloadFileBtn');

    fileButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const fileUrl = this.getAttribute('data-file');
            const docId = this.dataset.document;
            const sectorId = this.dataset.sector;

            const extension = fileUrl.split('.').pop().toLowerCase();

            const modal = new bootstrap.Modal(document.getElementById('fileModal'));
            modal.show();

            if (extension === 'pdf') {
                renderPDF(fileUrl); // 👈 PDF limpo sem barras
            } else {
                // Para outros arquivos ainda usa Google viewer
                document.getElementById('pdfContainer').innerHTML =
                    `<iframe src="https://docs.google.com/gview?url=${encodeURIComponent(fileUrl)}&embedded=true" width="100%" height="100%" style="border:none;"></iframe>`;
            }

            verificarVisualizacao(docId, sectorId);
        });
    });


    document.getElementById('fileModal').addEventListener('hidden.bs.modal', function () {
        fileFrame.src = '';
        clearTimeout(autoOpenTimer);
    });

    function renderPDF(url) {
        const container = document.getElementById('pdfContainer');
        container.innerHTML = '';

        pdfjsLib.getDocument(url).promise.then(pdf => {
            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                pdf.getPage(pageNum).then(page => {
                    const scale = 1.5;
                    const viewport = page.getViewport({ scale });

                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    canvas.style.display = 'block';
                    canvas.style.margin = '0 auto 20px';

                    container.appendChild(canvas);

                    page.render({
                        canvasContext: context,
                        viewport: viewport
                    });
                });
            }
        });
    }


    /* ================= MODAL DE VÍDEO ================= */

    const videoButtons = document.querySelectorAll('.open-video-modal');
    const videoFrame = document.getElementById('videoFrame');

    videoButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const link = this.getAttribute('data-link');
            const docId = this.dataset.document;
            const sectorId = this.dataset.sector;

            const embedLink = convertToEmbed(link);
            videoFrame.src = embedLink;

            const modal = new bootstrap.Modal(document.getElementById('videoModal'));
            modal.show();

            verificarVisualizacao(docId, sectorId);
        });
    });

    document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
        videoFrame.src = '';
        clearTimeout(autoOpenTimer);
    });

});

/* ================= YOUTUBE EMBED ================= */

function convertToEmbed(url) {
    const regex = /(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/;
    const match = url.match(regex);
    return match && match[1] ? `https://www.youtube.com/embed/${match[1]}` : url;
}
</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const videoButtons = document.querySelectorAll('.open-video-modal');
        const videoFrame = document.getElementById('videoFrame');
        videoButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const link = this.getAttribute('data-link');
                // Converte link YouTube normal para embed
                const embedLink = convertToEmbed(link);
                videoFrame.src = embedLink;
                const modal = new bootstrap.Modal(document.getElementById('videoModal'));
                modal.show();
            });
        });
        // Limpar o iframe ao fechar o modal
        document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
            videoFrame.src = '';
        });
        function convertToEmbed(url) {
            // Exemplo: https://www.youtube.com/watch?v=ID → https://www.youtube.com/embed/ID
            const regex = /(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/;
            const match = url.match(regex);
            if (match && match[1]) {
                return `https://www.youtube.com/embed/${match[1]}`;
            }
            return url; // fallback
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
</script>


<!-- third party js -->
<script src="<?php echo e(asset('assets/libs/datatables/datatables.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/pdfmake/pdfmake.min.js')); ?>"></script>
<!-- third party js ends -->
<!-- demo app -->
<script src="<?php echo e(asset('assets/js/pages/datatables.init.js')); ?>"></script>
<!-- end demo js-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.vertical', ["page_title"=> "Documentos"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp2\htdocs\teksea-intranet\resources\views/user/documents/index.blade.php ENDPATH**/ ?>
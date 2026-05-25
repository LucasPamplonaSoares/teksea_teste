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
                    <table id="documents-datatable" class="table table-striped table-hover w-100">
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
      <div class="modal-footer align-items-center justify-content-center gap-3">
        <span id="autoOpenCountdown" class="text-muted d-none" style="font-size:0.9rem;"></span>
        <button type="button" class="btn btn-danger d-none" id="btnRegistrarVisualizacaoArquivo">
            Registrar Visualização
        </button>
        <a href="#" id="downloadFileBtn" class="btn btn-success d-none" download>
            <i class="mdi mdi-download me-1"></i> Baixar Arquivo
        </a>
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
let currentFileUrl = null;
let currentIsNonPdf = false;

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
            const cameraModalEl = document.getElementById('cameraModal');
            const cameraModal = bootstrap.Modal.getInstance(cameraModalEl);
            cameraModal.hide();

            const video = document.getElementById('cameraVideo');
            if(video.srcObject){
                video.srcObject.getTracks().forEach(track => track.stop());
            }

            if (currentIsNonPdf && currentFileUrl) {
                // Exibe botão de download no fileModal em vez de fechar
                const btn = document.getElementById('btnRegistrarVisualizacaoArquivo');
                btn.classList.add('d-none');

                const dlBtn = document.getElementById('downloadFileBtn');
                dlBtn.href = currentFileUrl;
                dlBtn.classList.remove('d-none');

                // Atualiza a mensagem no container
                document.getElementById('pdfContainer').innerHTML = `
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-4">
                        <i class="mdi mdi-check-circle-outline" style="font-size:4rem; color:#28a745;"></i>
                        <h5 class="mt-3 text-success">Visualização registrada!</h5>
                        <p class="text-muted mt-2">Clique no botão abaixo para baixar o arquivo.</p>
                    </div>`;
            } else {
                alert('Visualização registrada com sucesso!');
            }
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

    /* -------- BOTÃO MANUAL DENTRO DO MODAL DE VÍDEO -------- */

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
                currentIsNonPdf = false;
                currentFileUrl = null;
                renderPDF(fileUrl, docId, sectorId);
            } else {
                currentIsNonPdf = true;
                currentFileUrl = fileUrl;

                const ext = extension.toUpperCase();
                document.getElementById('pdfContainer').innerHTML = `
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-4">
                        <i class="mdi mdi-file-document-outline" style="font-size:4rem; color:#6c757d;"></i>
                        <h5 class="mt-3">Arquivo <strong>.${ext}</strong></h5>
                        <p class="text-muted mt-2">
                            Este tipo de arquivo não pode ser visualizado diretamente no navegador.<br>
                            Para acessar o conteúdo, é necessário <strong>Registrar a Visualização</strong> e depois realizar o download.
                        </p>
                    </div>`;

                const btn = document.getElementById('btnRegistrarVisualizacaoArquivo');
                btn.classList.remove('d-none');
                btn.onclick = () => abrirCamera(docId, sectorId);
            }
        });
    });


    document.getElementById('fileModal').addEventListener('hidden.bs.modal', function () {
        clearTimeout(autoOpenTimer);
        const container = document.getElementById('pdfContainer');
        if (container._countdownInterval) {
            clearInterval(container._countdownInterval);
            delete container._countdownInterval;
        }
        if (container._scrollHandler) {
            container.removeEventListener('scroll', container._scrollHandler);
            delete container._scrollHandler;
        }
        container.innerHTML = '';
        const btn = document.getElementById('btnRegistrarVisualizacaoArquivo');
        btn.classList.add('d-none');
        btn.onclick = null;
        const countdown = document.getElementById('autoOpenCountdown');
        countdown.classList.add('d-none');
        countdown.textContent = '';
        const dlBtn = document.getElementById('downloadFileBtn');
        dlBtn.classList.add('d-none');
        dlBtn.href = '#';
        currentIsNonPdf = false;
        currentFileUrl = null;
    });

    function renderPDF(url, docId, sectorId) {
        const container = document.getElementById('pdfContainer');
        container.innerHTML = '';

        let viewTriggered = false;
        let countdownInterval = null;

        function triggerView() {
            if (!viewTriggered) {
                viewTriggered = true;

                const btn = document.getElementById('btnRegistrarVisualizacaoArquivo');
                const countdown = document.getElementById('autoOpenCountdown');

                btn.classList.remove('d-none');
                btn.onclick = () => {
                    clearTimeout(autoOpenTimer);
                    clearInterval(countdownInterval);
                    countdown.classList.add('d-none');
                    abrirCamera(docId, sectorId);
                };

                // Contagem regressiva de 5 segundos
                let seconds = 5;
                countdown.classList.remove('d-none');
                countdown.textContent = `Abrindo automaticamente em ${seconds}s...`;

                container._countdownInterval = countdownInterval = setInterval(() => {
                    seconds--;
                    if (seconds > 0) {
                        countdown.textContent = `Abrindo automaticamente em ${seconds}s...`;
                    } else {
                        clearInterval(countdownInterval);
                        countdown.classList.add('d-none');
                    }
                }, 1000);

                autoOpenTimer = setTimeout(() => {
                    abrirCamera(docId, sectorId);
                }, 5000);
            }
        }

        const scrollHandler = function () {
            const atBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 50;
            if (atBottom) triggerView();
        };

        if (container._scrollHandler) {
            container.removeEventListener('scroll', container._scrollHandler);
        }
        container._scrollHandler = scrollHandler;
        container.addEventListener('scroll', scrollHandler);

        pdfjsLib.getDocument(url).promise.then(pdf => {
            const availableWidth = container.clientWidth - 20;
            const renderQueue = [];

            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                renderQueue.push(
                    pdf.getPage(pageNum).then(page => {
                        const baseViewport = page.getViewport({ scale: 1 });
                        const scale = availableWidth / baseViewport.width;
                        const viewport = page.getViewport({ scale });

                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;
                        canvas.style.display = 'block';
                        canvas.style.margin = '0 auto 10px';
                        canvas.style.maxWidth = '100%';

                        container.appendChild(canvas);

                        return page.render({ canvasContext: context, viewport }).promise;
                    })
                );
            }

            Promise.all(renderQueue).then(() => {
                // Se o PDF não precisa de scroll, dispara direto
                if (container.scrollHeight <= container.clientHeight + 10) {
                    triggerView();
                }
            });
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
<!-- third party js ends -->
<script>
$(document).ready(function () {
    $('#documents-datatable').DataTable({
        scrollX: true,
        responsive: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        drawCallback: function () {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        }
    });
    $(".dataTables_length select").addClass('form-select form-select-sm');
    $(".dataTables_length label").addClass('form-label');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.vertical', ["page_title"=> "Documentos"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/user/documents/index.blade.php ENDPATH**/ ?>
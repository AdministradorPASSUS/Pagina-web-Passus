
<style>
    #modalEmergentePassus {
        display: none;
        position: fixed;
        z-index: 99999;
        inset: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.80);
        justify-content: center;
        align-items: center;
        padding: 15px;
        box-sizing: border-box;
    }

    #modalEmergentePassus .modal-contenido {
        position: relative;
        max-width: 950px;
        width: 100%;
        max-height: 95vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #modalEmergentePassus .modal-imagen {
        display: block;
        max-width: 100%;
        max-height: 88vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
    }

    #modalEmergentePassus .modal-cerrar {
        position: absolute;
        top: -15px;
        right: -15px;
        width: 38px;
        height: 38px;
        border: none;
        border-radius: 50%;
        background: #ffffff;
        color: #333;
        font-size: 25px;
        font-weight: bold;
        cursor: pointer;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,.3);
    }

    #modalEmergentePassus .modal-cerrar:hover {
        background: #00A54F;
        color: white;
    }

    /* Responsive para celulares */
    @media (max-width: 576px) {
        #modalEmergentePassus {
            padding: 10px;
        }

        #modalEmergentePassus .modal-contenido {
            max-width: 100%;
        }

        #modalEmergentePassus .modal-imagen {
            max-width: 100%;
            max-height: 85vh;
        }

        #modalEmergentePassus .modal-cerrar {
            top: -12px;
            right: -5px;
            width: 34px;
            height: 34px;
            font-size: 22px;
        }
    }
</style>

    <!-- Modal emergente -->
    <div id="modalEmergentePassus" role="dialog" aria-modal="true" aria-label="Información importante">
        <div class="modal-contenido">
            <button type="button" class="modal-cerrar" id="cerrarModalPassus" aria-label="Cerrar"> &times; </button>
            <img src="images/home/aviso_navideno.png" alt="Información importante Passus" class="modal-imagen">
        </div>
    </div>

<script>
    (function () {
        const modal = document.getElementById('modalEmergentePassus');
        const cerrar = document.getElementById('cerrarModalPassus');

        if (!modal || !cerrar) return;

        function abrirModal() {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function cerrarModal() {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        abrirModal();
        cerrar.addEventListener('click', cerrarModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                cerrarModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                cerrarModal();
            }
        });

    })();
</script>

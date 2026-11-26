<?php
/**
 * Footer template
 */
?>
    <!-- Rodapé -->
    <footer class="footer">
      <div class="container footer-content">
        <div>
          <strong>John Renner Ximenes de Paulo</strong> &copy; <?php echo date('Y'); ?>. Todos os direitos reservados.
        </div>
        <div>
          Operações • Growth • CRM • Gestão de Projetos (PMI)
        </div>
      </div>
    </footer>
  </div>

  <!-- Modal Lightbox for Project View -->
  <div class="modal-overlay" id="projectModal" role="dialog" aria-modal="true">
    <div class="modal-content">
      <button class="modal-close-btn" aria-label="Fechar">&times;</button>
      <div class="modal-img-container">
        <img id="modalImage" src="" alt="Projeto ampliado">
      </div>
      <div class="modal-caption">
        <h3 id="modalTitle">Título</h3>
        <p id="modalDesc">Descrição</p>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>

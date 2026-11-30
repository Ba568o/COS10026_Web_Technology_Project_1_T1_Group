<?php
/**
 * footer.inc — end of every page: brand block, "back to top" link, contact and GitHub links, copyright,
 * then closes </body> and </html>. Requirement A1 (shared .inc file) and the rubric's "GitHub link on the home page".
 * Plain HTML: it uses no PHP variables.
 */
?>
<footer class="site-footer">
      <div class="footer-main">
        <!-- Company branding -->
        <div class="footer-brand-content">
          <a href="index.php" class="footer-brand" aria-label="T1 Health &amp; Wellness home">
            <img src="images/logo.png" alt="" class="footer-logo" />
            <span class="footer-brand-text">
              <strong>T1</strong>
              <span>HEALTH &amp; WELLNESS</span>
            </span>
          </a>
          <h2 class="footer-heading">
            <?= t1_e('Better health. Smarter care.', 'Sức khỏe tốt hơn. Chăm sóc thông minh hơn.') ?>
          </h2>
          <p class="footer-description">
            <?= t1_e('Accessible digital healthcare and wellness services, designed around you.', 'Dịch vụ chăm sóc sức khỏe và thể chất số dễ tiếp cận, được thiết kế dành riêng cho bạn.') ?>
          </p>
        </div>

        <!-- Back-to-top link -->
        <a class="footer-back-to-top" href="#top">
          <span>
            <?= t1_e('TO THE SURFACE', 'LÊN ĐẦU TRANG') ?>
          </span>
          <i class="fa-solid fa-caret-up" aria-hidden="true"></i>
        </a>
      </div>

      <!-- Copyright and project resources -->
      <div class="footer-bottom">
        <p class="footer-copy">
          <?= t1_e('© 2026 T1 Health & Wellness. All rights reserved.', '© 2026 T1 Health & Wellness. Đã đăng ký bản quyền.') ?>
        </p>
        <nav class="footer-links" aria-label="Footer resources">
          <a href="mailto:104848806@student.swin.edu.au" title="T1W&H@mail.com">
            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
            <span>
              <?= t1_e('Email us', 'Liên hệ qua email') ?>
            </span>
          </a>
          <span class="footer-separator" aria-hidden="true">·</span>
          <!-- GitHub links: the repository owner is "Ba568o" (letter o), the same name as in project1/LICENSE.
               The rubric needs a working GitHub link on the site, so keep both links below in sync. -->
          <!-- Part 2 runs on PHP + MySQL, which GitHub Pages cannot host, so this links to the project2 source folder. -->
          <a
            href="https://github.com/Ba568o/COS10026_Web_Technology_Project_1_T1_Group/tree/main/project2"
            title="T1 Health & Wellness - Project 2 source code on GitHub"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fa-brands fa-github" aria-hidden="true"></i>
            <span>
              <?= t1_e('Project 2 on GitHub', 'Project 2 trên GitHub') ?>
            </span>
          </a>
          <span class="footer-separator" aria-hidden="true">·</span>
          <a
            href="https://github.com/Ba568o/COS10026_Web_Technology_Project_1_T1_Group"
            title="T1 Health & Wellness - GitHub Repository"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fa-brands fa-github" aria-hidden="true"></i>
            <span>
              <?= t1_e('GitHub Repository', 'Kho lưu trữ GitHub') ?>
            </span>
          </a>
          <span class="footer-separator" aria-hidden="true">·</span>
          <a
            href="https://104848806.atlassian.net/jira/software/projects/T123/summary"
            title="T1 Health & Wellness - Jira Project"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fa-brands fa-jira" aria-hidden="true"></i>
            <span>
              <?= t1_e('Jira Project', 'Dự án Jira') ?>
            </span>
          </a>
        </nav>
      </div>

      <!-- Website standards and deployment status -->
      <p class="footer-status">
        <span>
          <?= t1_e('Valid HTML5 & CSS3', 'HTML5 & CSS3 hợp lệ') ?>
        </span>
        <span aria-hidden="true">·</span>
        <span>
          <?= t1_e('WCAG 2.1 AA', 'Đạt chuẩn tiếp cận web WCAG 2.1 AA') ?>
        </span>
        <span aria-hidden="true">·</span>
        <span>
          <?= t1_e('PHP & MySQL', 'PHP & MySQL') ?>
        </span>
      </p>
    </footer>
  </body>
</html>

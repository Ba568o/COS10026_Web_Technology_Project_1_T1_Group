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
            <span class="language-en">Better health. Smarter care.</span>
            <span class="language-vi">Sức khỏe tốt hơn. Chăm sóc thông minh hơn.</span>
          </h2>
          <p class="footer-description">
            <span class="language-en">Accessible digital healthcare and wellness services, designed around you.</span>
            <span class="language-vi">Dịch vụ chăm sóc sức khỏe và thể chất số dễ tiếp cận, được thiết kế dành riêng cho bạn.</span>
          </p>
        </div>

        <!-- Back-to-top link -->
        <a class="footer-back-to-top" href="#top">
          <span>
            <span class="language-en">TO THE SURFACE</span>
            <span class="language-vi">LÊN ĐẦU TRANG</span>
          </span>
          <i class="fa-solid fa-caret-up" aria-hidden="true"></i>
        </a>
      </div>

      <!-- Copyright and project resources -->
      <div class="footer-bottom">
        <p class="footer-copy">
          <span class="language-en">&copy; 2026 T1 Health &amp; Wellness. All rights reserved.</span>
          <span class="language-vi">&copy; 2026 T1 Health &amp; Wellness. Đã đăng ký bản quyền.</span>
        </p>
        <nav class="footer-links" aria-label="Footer resources">
          <a href="mailto:104848806@student.swin.edu.au" title="T1W&H@mail.com">
            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
            <span>
              <span class="language-en">Email us</span>
              <span class="language-vi">Liên hệ qua email</span>
            </span>
          </a>
          <span class="footer-separator" aria-hidden="true">·</span>
          <!-- TODO (team) — KIỂM TRA: tên chủ repo trong 2 link GitHub dưới đây là "Ba568o" (chữ o).
               Nếu tên tài khoản GitHub thật là "Ba5680" (số 0) thì sửa ở cả 2 link (dòng href).
               Rubric yêu cầu link GitHub có trên trang chủ: link hỏng = mất điểm Submission Quality. -->
          <!-- Part 2 runs on PHP + MySQL, which GitHub Pages cannot host, so this links to the project2 source folder. -->
          <a
            href="https://github.com/Ba568o/COS10026_Web_Technology_Project_1_T1_Group/tree/main/project2"
            title="T1 Health & Wellness - Project 2 source code on GitHub"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fa-brands fa-github" aria-hidden="true"></i>
            <span>
              <span class="language-en">Project 2 on GitHub</span>
              <span class="language-vi">Project 2 trên GitHub</span>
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
              <span class="language-en">GitHub Repository</span>
              <span class="language-vi">Kho lưu trữ GitHub</span>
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
              <span class="language-en">Jira Project</span>
              <span class="language-vi">Dự án Jira</span>
            </span>
          </a>
        </nav>
      </div>

      <!-- Website standards and deployment status -->
      <p class="footer-status">
        <span>
          <span class="language-en">Valid HTML5 &amp; CSS3</span>
          <span class="language-vi">HTML5 &amp; CSS3 hợp lệ</span>
        </span>
        <span aria-hidden="true">·</span>
        <span>
          <span class="language-en">WCAG 2.1 AA</span>
          <span class="language-vi">Đạt chuẩn tiếp cận web WCAG 2.1 AA</span>
        </span>
        <span aria-hidden="true">·</span>
        <span>
          <span class="language-en">PHP &amp; MySQL</span>
          <span class="language-vi">PHP &amp; MySQL</span>
        </span>
      </p>
    </footer>
  </body>
</html>

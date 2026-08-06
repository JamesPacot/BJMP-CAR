        </div>
      </main>
    </div>
    <script>
      (() => {
        const key = 'bjmp-scroll-position';
        const saved = sessionStorage.getItem(key);
        if (saved) {
          sessionStorage.removeItem(key);
          requestAnimationFrame(() => {
            window.scrollTo(0, Number(saved) || 0);
          });
        }

        document.querySelectorAll('form').forEach((form) => {
          form.addEventListener('submit', () => {
            sessionStorage.setItem(key, String(window.scrollY));
          });
        });
      })();
    </script>
  </body>
</html>

<?php

/**
 * Redirect ke folder public jika DocumentRoot mengarah ke folder proyek (bukan public).
 */
header('Location: public/');
exit;

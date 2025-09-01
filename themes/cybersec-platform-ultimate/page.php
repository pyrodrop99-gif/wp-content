<?php
/**
 * Template for displaying single pages
 * CyberSec Pro Platform Theme
 */

get_header(); ?>

<main class="page-content">
    <!-- خلفية ديناميكية -->
    <div class="dynamic-background"></div>
    <div class="animated-lines">
        <div class="line line-horizontal" style="top: 20%; animation-delay: 0s;"></div>
        <div class="line line-horizontal" style="top: 60%; animation-delay: 3s;"></div>
        <div class="line line-vertical" style="left: 30%; animation-delay: 1s;"></div>
        <div class="line line-vertical" style="left: 70%; animation-delay: 4s;"></div>
    </div>

    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-article'); ?>>
                <div class="page-content-wrapper">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">',
                        'after'  => '</div>',
                    ));
                    ?>
                </div>

                <?php if (comments_open() || get_comments_number()): ?>
                    <div class="page-comments">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<style>
.page-content {
    padding-top: 120px; /* للتعويض عن الرأس الثابت */
    min-height: 100vh;
    position: relative;
}

.page-article {
    background: rgba(26, 26, 46, 0.9);
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    margin-bottom: 2rem;
    overflow: hidden;
}



.page-content-wrapper {
    padding: 3rem 2rem;
    color: var(--light-text);
    line-height: 1.8;
    font-size: 1.1rem;
}

.page-content-wrapper h1,
.page-content-wrapper h2,
.page-content-wrapper h3,
.page-content-wrapper h4,
.page-content-wrapper h5,
.page-content-wrapper h6 {
    color: var(--primary-color);
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.page-content-wrapper h2 {
    border-bottom: 2px solid rgba(0, 212, 255, 0.3);
    padding-bottom: 0.5rem;
}

.page-content-wrapper p {
    margin-bottom: 1.5rem;
}

.page-content-wrapper ul,
.page-content-wrapper ol {
    margin-left: 2rem;
    margin-bottom: 1.5rem;
}

.page-content-wrapper li {
    margin-bottom: 0.5rem;
}

.page-content-wrapper a {
    color: var(--primary-color);
    text-decoration: underline;
    transition: all 0.3s ease;
}

.page-content-wrapper a:hover {
    color: var(--accent-color);
    text-decoration: none;
}

.page-content-wrapper img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
    border: 1px solid rgba(0, 212, 255, 0.2);
}

.page-content-wrapper blockquote {
    background: rgba(0, 212, 255, 0.1);
    border-left: 4px solid var(--primary-color);
    padding: 1rem 2rem;
    margin: 2rem 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: var(--gray-text);
}

.page-content-wrapper pre,
.page-content-wrapper code {
    background: rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(0, 212, 255, 0.3);
    border-radius: 5px;
    font-family: 'Courier New', monospace;
    color: var(--success-color);
}

.page-content-wrapper pre {
    padding: 1rem;
    overflow-x: auto;
    margin: 1rem 0;
}

.page-content-wrapper code {
    padding: 0.2rem 0.5rem;
    font-size: 0.9rem;
}

.page-links {
    text-align: center;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 212, 255, 0.2);
}

.page-links a {
    background: var(--gradient-primary);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    margin: 0 0.5rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.page-links a:hover {
    transform: translateY(-2px);
    box-shadow: var(--box-shadow);
}

.page-comments {
    padding: 2rem;
    border-top: 1px solid rgba(0, 212, 255, 0.2);
}

/* تصميم متجاوب */
@media (max-width: 768px) {
    .page-content {
        padding-top: 100px;
    }
    
    .page-header {
        padding: 2rem 1rem 1.5rem;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .page-excerpt {
        font-size: 1rem;
    }
    
    .page-content-wrapper {
        padding: 2rem 1rem;
        font-size: 1rem;
    }
    
    .page-content-wrapper ul,
    .page-content-wrapper ol {
        margin-left: 1rem;
    }
}

/* تأثيرات التحميل */
.page-article {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<?php get_footer(); ?>

const fs = require('fs');
const path = require('path');

const themeDir = path.join(__dirname, 'reiki-academy-theme');
const filesToProcess = [
  { php: 'page-about.php', html: 'about_content.html' },
  { php: 'page-learn-reiki.php', html: 'learn-reiki_content.html' },
  { php: 'page-healing-sessions.php', html: 'healing-sessions_content.html' },
  { php: 'page-podcast.php', html: 'podcast_content.html' },
  { php: 'page-learn-vedic-healing.php', html: 'study-vedic-healing_content.html' },
  { php: 'page-meditation-sacred-sound.php', html: 'meditation-sacred-sound_content.html' },
  { php: 'page-pilgrimages.php', html: 'pilgrimages_content.html' },
  { php: 'page-private-mentoring.php', html: 'private-mentoring_content.html' },
  { php: 'page-contact.php', html: 'contact_content.html' }
];

filesToProcess.forEach(file => {
  const phpPath = path.join(themeDir, file.php);
  if (!fs.existsSync(phpPath)) {
    console.log(`File not found: ${phpPath}`);
    return;
  }

  const content = fs.readFileSync(phpPath, 'utf8');

  // Match the contents of the else block
  // It starts with "} else {" (usually with optional spacing and maybe newlines)
  // followed by "?>" and ends with "<?php" followed by "}" or "endif;" or similar
  const elseBlockRegex = /}\s*else\s*\{\s*\?>([\s\S]*?)<\?php\s*\}/i;
  const match = content.match(elseBlockRegex);

  if (!match) {
    console.log(`Failed to match else block in: ${file.php}`);
    return;
  }

  let htmlContent = match[1].trim();

  // Replace get_template_directory_uri() references
  htmlContent = htmlContent.replace(/<\?php\s*echo\s*esc_url\(\s*get_template_directory_uri\(\)\s*\);\s*\?>/gi, '/wp-content/themes/reiki-academy-theme');

  // Replace home_url( '/...' ) references
  htmlContent = htmlContent.replace(/<\?php\s*echo\s*esc_url\(\s*home_url\(\s*['"](.*?)['"]\s*\)\s*\);\s*\?>/gi, '$1');

  // Replace esc_html_e( '...', 'reiki-academy' ) or esc_html__( '...', 'reiki-academy' )
  htmlContent = htmlContent.replace(/<\?php\s*esc_html_(?:e|__)\(\s*(['"])(.*?)\1\s*,\s*['"]reiki-academy['"]\s*\);\s*\?>/gi, '$2');

  // Replace escaped single quotes if any in esc_html_e block (e.g. Los Angeles\' -> Los Angeles')
  // Note: we can do a simple replacement if needed, but let's handle standard slashes
  htmlContent = htmlContent.replace(/\\'/g, "'");
  htmlContent = htmlContent.replace(/\\"/g, '"');

  const outputPath = path.join(__dirname, file.html);
  fs.writeFileSync(outputPath, htmlContent, 'utf8');
  console.log(`Successfully extracted and saved: ${file.html}`);
});

const fs = require('fs');
const path = require('path');
const { exec } = require('child_process');

const themeDir = path.join(__dirname, 'reiki-academy-theme');
const themeCssDir = path.join(themeDir, 'css');
const themeJsDir = path.join(themeDir, 'js');
const themeImgDir = path.join(themeDir, 'images');

// 1. Create directories
console.log('✦ Creating directories inside reiki-academy-theme...');
[themeCssDir, themeJsDir, themeImgDir].forEach(dir => {
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
});

// 2. Helper to copy file
function copyFile(src, dest) {
  try {
    fs.copyFileSync(src, dest);
    console.log(`✓ Copied: ${path.basename(src)} -> ${path.relative(__dirname, dest)}`);
  } catch (err) {
    console.error(`✗ Error copying ${src}:`, err.message);
  }
}

// 3. Copy Stylesheets
console.log('\n✦ Copying Stylesheets...');
copyFile(path.join(__dirname, 'css', 'style.css'), path.join(themeCssDir, 'style.css'));
copyFile(path.join(__dirname, 'css', 'animations.css'), path.join(themeCssDir, 'animations.css'));

// 4. Copy Scripts
console.log('\n✦ Copying Scripts...');
copyFile(path.join(__dirname, 'js', 'main.js'), path.join(themeJsDir, 'main.js'));
copyFile(path.join(__dirname, 'js', 'animations.js'), path.join(themeJsDir, 'animations.js'));

// 5. Copy Images & Screenshot
console.log('\n✦ Copying Images...');
const imagesSrcDir = path.join(__dirname, 'assets', 'images');
if (fs.existsSync(imagesSrcDir)) {
  const images = fs.readdirSync(imagesSrcDir);
  images.forEach(img => {
    const srcPath = path.join(imagesSrcDir, img);
    const destPath = path.join(themeImgDir, img);
    copyFile(srcPath, destPath);
  });

  // Copy one image as theme screenshot
  const screenshotSrc = path.join(imagesSrcDir, 'india_connection.png');
  const screenshotDest = path.join(themeDir, 'screenshot.png');
  if (fs.existsSync(screenshotSrc)) {
    copyFile(screenshotSrc, screenshotDest);
    console.log('✓ Created theme screenshot.png');
  }
} else {
  console.log('✗ Source images directory not found!');
}

// 6. Compress folder to ZIP via PowerShell
console.log('\n✦ Compressing theme into ZIP package...');
const zipCmd = `powershell -Command "Compress-Archive -Path 'reiki-academy-theme' -DestinationPath 'reiki-academy-theme.zip' -Force"`;

exec(zipCmd, (err, stdout, stderr) => {
  if (err) {
    console.error('✗ Compressing failed:', err.message);
    console.error(stderr);
    return;
  }
  console.log('\n✦ --------------------------------------------------');
  console.log('✦ SUCCESS: reiki-academy-theme.zip has been generated!');
  console.log('✦ You can now install this file in your WordPress dashboard.');
  console.log('✦ --------------------------------------------------');
});

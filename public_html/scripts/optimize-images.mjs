import sharp from 'sharp';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const images = [
  'assets/images/solutions-images/outdoor-hospital/22.png',
  'assets/images/solutions-images/schools/indoor/10.png',
];

for (const image of images) {
  const source = join(root, image);
  const destination = source.replace(/\.png$/i, '.webp');
  await sharp(source).webp({ quality: 82, effort: 5 }).toFile(destination);
}

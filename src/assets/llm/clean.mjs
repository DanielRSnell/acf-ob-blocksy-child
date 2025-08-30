#!/usr/bin/env node

/**
 * LLM Asset Cleaner
 * 
 * Cleans up downloaded files while preserving documentation files (.md)
 * and the directory structure for future downloads.
 */

import { promises as fs } from 'fs';
import { join, dirname, extname } from 'path';
import { fileURLToPath } from 'url';

// Get current directory
const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);

// Configuration
const CONFIG = {
  baseDir: __dirname,
  preserveExtensions: ['.md', '.mjs'],
  preserveFiles: ['index.php', 'readme.md', 'download.log'],
  categories: ['css', 'js', 'fonts', 'images', 'other']
};

class AssetCleaner {
  constructor() {
    this.deletedFiles = [];
    this.preservedFiles = [];
    this.errors = [];
  }

  /**
   * Main cleaning function
   */
  async clean() {
    console.log('🧹 LLM Asset Cleaner');
    console.log('===================');
    console.log('');

    try {
      // Clean each category directory
      for (const category of CONFIG.categories) {
        await this.cleanCategory(category);
      }

      // Clean root level downloaded files
      await this.cleanRootFiles();

      // Show summary
      this.showSummary();

    } catch (error) {
      console.error('❌ Cleaning failed:', error.message);
      process.exit(1);
    }
  }

  /**
   * Clean files in a category directory
   */
  async cleanCategory(category) {
    const categoryPath = join(CONFIG.baseDir, category);

    try {
      const exists = await this.fileExists(categoryPath);
      if (!exists) {
        console.log(`📁 Category '${category}' doesn't exist - skipping`);
        return;
      }

      const files = await fs.readdir(categoryPath);
      let categoryDeleted = 0;
      let categoryPreserved = 0;

      for (const file of files) {
        const filePath = join(categoryPath, file);
        const stat = await fs.stat(filePath);

        if (stat.isFile()) {
          if (this.shouldPreserveFile(file)) {
            this.preservedFiles.push(`${category}/${file}`);
            categoryPreserved++;
          } else {
            try {
              await fs.unlink(filePath);
              this.deletedFiles.push(`${category}/${file}`);
              categoryDeleted++;
            } catch (error) {
              this.errors.push(`Failed to delete ${category}/${file}: ${error.message}`);
            }
          }
        }
      }

      if (categoryDeleted > 0 || categoryPreserved > 0) {
        console.log(`📂 ${category}/`);
        if (categoryDeleted > 0) {
          console.log(`   ❌ Deleted: ${categoryDeleted} files`);
        }
        if (categoryPreserved > 0) {
          console.log(`   ✅ Preserved: ${categoryPreserved} files`);
        }
      }

    } catch (error) {
      this.errors.push(`Failed to clean category '${category}': ${error.message}`);
    }
  }

  /**
   * Clean root level files (excluding directories and preserved files)
   */
  async cleanRootFiles() {
    try {
      const files = await fs.readdir(CONFIG.baseDir);
      let rootDeleted = 0;
      let rootPreserved = 0;

      for (const file of files) {
        const filePath = join(CONFIG.baseDir, file);
        const stat = await fs.stat(filePath);

        if (stat.isFile()) {
          if (this.shouldPreserveFile(file)) {
            this.preservedFiles.push(file);
            rootPreserved++;
          } else {
            try {
              await fs.unlink(filePath);
              this.deletedFiles.push(file);
              rootDeleted++;
            } catch (error) {
              this.errors.push(`Failed to delete ${file}: ${error.message}`);
            }
          }
        }
      }

      if (rootDeleted > 0 || rootPreserved > 0) {
        console.log(`📁 Root directory`);
        if (rootDeleted > 0) {
          console.log(`   ❌ Deleted: ${rootDeleted} files`);
        }
        if (rootPreserved > 0) {
          console.log(`   ✅ Preserved: ${rootPreserved} files`);
        }
      }

    } catch (error) {
      this.errors.push(`Failed to clean root directory: ${error.message}`);
    }
  }

  /**
   * Determine if a file should be preserved
   */
  shouldPreserveFile(filename) {
    const ext = extname(filename).toLowerCase();
    
    // Preserve by extension
    if (CONFIG.preserveExtensions.includes(ext)) {
      return true;
    }

    // Preserve specific files
    if (CONFIG.preserveFiles.includes(filename.toLowerCase())) {
      return true;
    }

    return false;
  }

  /**
   * Check if file exists
   */
  async fileExists(path) {
    try {
      await fs.access(path);
      return true;
    } catch {
      return false;
    }
  }

  /**
   * Show cleaning summary
   */
  showSummary() {
    console.log('');
    console.log('📊 Cleaning Summary');
    console.log('==================');
    console.log(`✅ Files deleted: ${this.deletedFiles.length}`);
    console.log(`🛡️  Files preserved: ${this.preservedFiles.length}`);
    console.log(`❌ Errors: ${this.errors.length}`);

    if (this.errors.length > 0) {
      console.log('');
      console.log('❌ Errors encountered:');
      this.errors.forEach(error => console.log(`   ${error}`));
    }

    if (this.deletedFiles.length > 0) {
      console.log('');
      console.log('🗑️  Deleted files:');
      this.deletedFiles.forEach(file => console.log(`   ${file}`));
    }

    if (this.preservedFiles.length > 0) {
      console.log('');
      console.log('🛡️  Preserved files:');
      this.preservedFiles.forEach(file => console.log(`   ${file}`));
    }

    console.log('');
    console.log('🎉 Cleaning completed!');
    console.log('💡 Directory structure preserved for future downloads');
  }
}

// Handle command line arguments
const args = process.argv.slice(2);
const command = args[0];

if (command === 'help' || command === '--help' || command === '-h') {
  console.log(`
🧹 LLM Asset Cleaner

Usage: node clean.mjs [options]

Options:
  help, --help, -h    Show this help message

Description:
  Cleans up downloaded asset files while preserving:
  - Documentation files (.md)
  - Script files (.mjs)
  - Index files (index.php)
  - Download logs (download.log)
  - Directory structure

Examples:
  node clean.mjs              Clean all downloaded assets
  node clean.mjs help         Show this help

The cleaner will remove downloaded CSS, JS, font, image, and other files
but keep the directory structure and documentation intact for future use.
`);
  process.exit(0);
}

// Run the cleaner
const cleaner = new AssetCleaner();
cleaner.clean().catch(error => {
  console.error('💥 Unexpected error:', error);
  process.exit(1);
});
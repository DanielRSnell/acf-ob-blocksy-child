#!/usr/bin/env node

/**
 * Site Asset Downloader for LLM Reference
 * 
 * Downloads files from the WordPress site to local assets directory
 * for LLM reference when building components or functionality.
 * 
 * Usage:
 *   node download.mjs <command> [options]
 * 
 * Commands:
 *   download <path> [filename]  Download a specific file
 *   blocksy                     Download Blocksy essential files
 *   preset <name>               Download a preset collection
 *   list                        List available presets
 *   log                         Show download log
 *   cleanup                     Clean up old files
 */

import fs from 'fs/promises';
import path from 'path';
import { createWriteStream } from 'fs';
import { pipeline } from 'stream/promises';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

class SiteAssetDownloader {
    constructor() {
        // Navigate from includes/utils back to theme root
        this.configPath = path.join(__dirname, '../../site.json');
        this.config = null;
        this.logFile = null;
    }

    async init() {
        try {
            const configData = await fs.readFile(this.configPath, 'utf8');
            this.config = JSON.parse(configData);
            this.logFile = path.join(this.config.download.output_dir, 'download.log');
            
            // Ensure output directories exist
            await this.ensureDirectories();
            
            console.log(`🌐 Site: ${this.config.name}`);
            console.log(`🔗 Base URL: ${this.config.base}`);
        } catch (error) {
            console.error('❌ Error loading site.json:', error.message);
            console.log('💡 Make sure site.json exists in the theme root directory.');
            process.exit(1);
        }
    }

    async ensureDirectories() {
        const baseDir = this.config.download.output_dir;
        const categories = Object.keys(this.config.download.categories);
        
        // Create base directory
        await fs.mkdir(baseDir, { recursive: true });
        
        // Create category directories
        for (const category of categories) {
            await fs.mkdir(path.join(baseDir, category), { recursive: true });
            
            // Add security index files
            const indexPath = path.join(baseDir, category, 'index.php');
            try {
                await fs.access(indexPath);
            } catch {
                await fs.writeFile(indexPath, '<?php\\n// Silence is golden.');
            }
        }
    }

    getFileCategory(filePath) {
        const ext = path.extname(filePath).toLowerCase().slice(1);
        const categories = this.config.download.categories;
        
        for (const [category, extensions] of Object.entries(categories)) {
            if (extensions.includes('*') || extensions.includes(ext)) {
                return category === 'other' ? 'other' : category;
            }
        }
        
        return 'other';
    }

    async downloadFile(relativePath, customFilename = null) {
        const fullUrl = this.config.base + relativePath;
        const category = this.getFileCategory(relativePath);
        const filename = customFilename || path.basename(relativePath).split('?')[0];
        const outputPath = path.join(this.config.download.output_dir, category, filename);
        
        console.log(`📥 Downloading: ${fullUrl}`);
        console.log(`📁 Category: ${category}`);
        console.log(`💾 Output: ${outputPath}`);
        
        try {
            const response = await fetch(fullUrl, {
                timeout: this.config.download.timeout
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const fileStream = createWriteStream(outputPath);
            await pipeline(response.body, fileStream);
            
            const stats = await fs.stat(outputPath);
            const result = {
                success: true,
                url: fullUrl,
                path: outputPath,
                size: stats.size,
                category: category,
                timestamp: new Date().toISOString()
            };
            
            await this.logDownload(result);
            console.log(`✅ Success: ${filename} (${this.formatBytes(stats.size)})`);
            
            return result;
        } catch (error) {
            const result = {
                success: false,
                url: fullUrl,
                path: outputPath,
                error: error.message,
                timestamp: new Date().toISOString()
            };
            
            await this.logDownload(result);
            console.log(`❌ Failed: ${error.message}`);
            
            return result;
        }
    }

    async downloadBlocksyFiles() {
        console.log('🎨 Downloading Blocksy essential files...');
        const files = [
            { path: this.config.paths.blocksy.main_css, name: 'blocksy-main.min.css' },
            { path: this.config.paths.blocksy.global_css, name: 'blocksy-global.css' }
        ];
        
        const results = [];
        for (const file of files) {
            const result = await this.downloadFile(file.path, file.name);
            results.push(result);
        }
        
        const successful = results.filter(r => r.success).length;
        console.log(`📊 Downloaded ${successful}/${results.length} files`);
        
        return results;
    }

    async downloadPreset(presetName) {
        if (!this.config.presets[presetName]) {
            console.log(`❌ Preset '${presetName}' not found`);
            console.log('📋 Available presets:', Object.keys(this.config.presets).join(', '));
            return;
        }
        
        const files = this.config.presets[presetName];
        console.log(`📦 Downloading preset: ${presetName} (${files.length} files)`);
        
        const results = [];
        for (const filePath of files) {
            const result = await this.downloadFile(filePath);
            results.push(result);
        }
        
        const successful = results.filter(r => r.success).length;
        console.log(`📊 Downloaded ${successful}/${results.length} files from preset`);
        
        return results;
    }

    async listPresets() {
        console.log('📋 Available Presets:\\n');
        
        for (const [name, files] of Object.entries(this.config.presets)) {
            console.log(`🎯 ${name}:`);
            files.forEach(file => console.log(`   - ${file}`));
            console.log('');
        }
    }

    async showLog(limit = 20) {
        try {
            const logContent = await fs.readFile(this.logFile, 'utf8');
            const lines = logContent.trim().split('\\n').slice(-limit);
            
            console.log(`📜 Recent Downloads (last ${limit}):\\n`);
            lines.forEach(line => {
                if (line.trim()) {
                    console.log(line);
                }
            });
        } catch (error) {
            console.log('📜 No download log found yet.');
        }
    }

    async cleanup(daysOld = 7) {
        const cutoffTime = Date.now() - (daysOld * 24 * 60 * 60 * 1000);
        let deletedCount = 0;
        
        console.log(`🧹 Cleaning up files older than ${daysOld} days...`);
        
        const categories = Object.keys(this.config.download.categories);
        
        for (const category of categories) {
            const categoryDir = path.join(this.config.download.output_dir, category);
            
            try {
                const files = await fs.readdir(categoryDir);
                
                for (const file of files) {
                    if (file === 'index.php') continue;
                    
                    const filePath = path.join(categoryDir, file);
                    const stats = await fs.stat(filePath);
                    
                    if (stats.mtime.getTime() < cutoffTime) {
                        await fs.unlink(filePath);
                        deletedCount++;
                        console.log(`🗑️  Deleted: ${file}`);
                    }
                }
            } catch (error) {
                // Directory might not exist, skip
            }
        }
        
        console.log(`✅ Cleanup complete: ${deletedCount} files deleted`);
    }

    async logDownload(result) {
        const logEntry = `[${result.timestamp}] ${result.success ? 'SUCCESS' : 'FAILED'}: ${result.url} -> ${result.path}${result.size ? ` (${this.formatBytes(result.size)})` : ''}${result.error ? ` - ${result.error}` : ''}\\n`;
        
        try {
            await fs.appendFile(this.logFile, logEntry);
        } catch (error) {
            // Ignore log errors
        }
    }

    formatBytes(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    showHelp() {
        console.log(`
🚀 Site Asset Downloader

Usage: node download.mjs <command> [options]

Commands:
  download <path> [filename]  Download a specific file from relative path
  blocksy                     Download Blocksy essential CSS files  
  preset <name>               Download a preset collection of files
  list                        List all available presets
  log [limit]                 Show download log (default: 20 entries)
  cleanup [days]              Clean up files older than X days (default: 7)
  help                        Show this help message

Examples:
  node download.mjs download "/wp-content/themes/blocksy/style.css"
  node download.mjs blocksy
  node download.mjs preset woocommerce
  node download.mjs log 50
  node download.mjs cleanup 3

Configuration:
  Edit site.json to customize base URL, paths, and presets.
        `);
    }
}

// CLI Handler
async function main() {
    const args = process.argv.slice(2);
    const command = args[0] || 'help';
    
    const downloader = new SiteAssetDownloader();
    await downloader.init();
    
    switch (command) {
        case 'download':
            if (!args[1]) {
                console.log('❌ Error: Please provide a relative path to download');
                console.log('Example: node download.mjs download "/wp-content/themes/blocksy/style.css"');
                break;
            }
            await downloader.downloadFile(args[1], args[2]);
            break;
            
        case 'blocksy':
            await downloader.downloadBlocksyFiles();
            break;
            
        case 'preset':
            if (!args[1]) {
                console.log('❌ Error: Please specify a preset name');
                await downloader.listPresets();
                break;
            }
            await downloader.downloadPreset(args[1]);
            break;
            
        case 'list':
            await downloader.listPresets();
            break;
            
        case 'log':
            const limit = parseInt(args[1]) || 20;
            await downloader.showLog(limit);
            break;
            
        case 'cleanup':
            const days = parseInt(args[1]) || 7;
            await downloader.cleanup(days);
            break;
            
        case 'help':
        default:
            downloader.showHelp();
            break;
    }
}

// Run CLI
main().catch(console.error);
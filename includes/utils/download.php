<?php
/**
 * Site Asset Downloader for LLM Reference
 *
 * Downloads files from the current WordPress site to local assets directory
 * for LLM reference when building components or functionality.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class SiteAssetDownloader {
	
	/**
	 * Base directory for LLM assets
	 */
	private $llm_assets_dir;
	
	/**
	 * Site URL
	 */
	private $site_url;
	
	/**
	 * Constructor
	 */
	public function __construct() {
		$this->llm_assets_dir = get_stylesheet_directory() . '/src/assets/llm';
		$this->site_url = home_url();
		
		// Ensure directories exist
		$this->ensure_directories();
	}
	
	/**
	 * Ensure LLM asset directories exist
	 */
	private function ensure_directories() {
		$dirs = [
			$this->llm_assets_dir,
			$this->llm_assets_dir . '/css',
			$this->llm_assets_dir . '/js',
			$this->llm_assets_dir . '/images',
			$this->llm_assets_dir . '/fonts',
			$this->llm_assets_dir . '/other'
		];
		
		foreach ( $dirs as $dir ) {
			if ( ! is_dir( $dir ) ) {
				wp_mkdir_p( $dir );
			}
		}
		
		// Add security index files
		foreach ( $dirs as $dir ) {
			$index_file = $dir . '/index.php';
			if ( ! file_exists( $index_file ) ) {
				file_put_contents( $index_file, "<?php\n// Silence is golden." );
			}
		}
	}
	
	/**
	 * Download a file from relative path
	 *
	 * @param string $relative_path The relative path (e.g., '/wp-content/themes/blocksy/...')
	 * @param string $local_filename Optional custom filename
	 * @return array Result with success status and details
	 */
	public function download_file( $relative_path, $local_filename = null ) {
		// Clean the relative path
		$relative_path = ltrim( $relative_path, '/' );
		
		// Build full URL
		$full_url = $this->site_url . '/' . $relative_path;
		
		// Determine file type and target directory
		$file_info = $this->analyze_file_path( $relative_path );
		$target_dir = $this->llm_assets_dir . '/' . $file_info['type'];
		
		// Generate local filename if not provided
		if ( ! $local_filename ) {
			$local_filename = $file_info['filename'];
		}
		
		$local_path = $target_dir . '/' . $local_filename;
		
		// Download the file
		$result = $this->fetch_and_save( $full_url, $local_path );
		
		// Add metadata
		$result['source_url'] = $full_url;
		$result['local_path'] = $local_path;
		$result['relative_local_path'] = str_replace( get_stylesheet_directory() . '/', '', $local_path );
		$result['file_type'] = $file_info['type'];
		$result['downloaded_at'] = current_time( 'mysql' );
		
		// Log the download
		$this->log_download( $result );
		
		return $result;
	}
	
	/**
	 * Analyze file path to determine type and filename
	 *
	 * @param string $path File path
	 * @return array File information
	 */
	private function analyze_file_path( $path ) {
		$extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		$filename = basename( $path );
		
		// Remove query parameters for filename
		$filename = preg_replace( '/\?.*$/', '', $filename );
		
		// Add original extension if missing
		if ( ! pathinfo( $filename, PATHINFO_EXTENSION ) && $extension ) {
			$filename .= '.' . $extension;
		}
		
		// Determine file type
		$type_map = [
			'css' => 'css',
			'js' => 'js',
			'png' => 'images',
			'jpg' => 'images',
			'jpeg' => 'images',
			'gif' => 'images',
			'svg' => 'images',
			'webp' => 'images',
			'woff' => 'fonts',
			'woff2' => 'fonts',
			'ttf' => 'fonts',
			'eot' => 'fonts',
		];
		
		$file_type = isset( $type_map[ $extension ] ) ? $type_map[ $extension ] : 'other';
		
		return [
			'filename' => $filename,
			'extension' => $extension,
			'type' => $file_type
		];
	}
	
	/**
	 * Fetch file from URL and save locally
	 *
	 * @param string $url Source URL
	 * @param string $local_path Local file path
	 * @return array Result with success status
	 */
	private function fetch_and_save( $url, $local_path ) {
		$result = [
			'success' => false,
			'message' => '',
			'file_size' => 0
		];
		
		// Use WordPress HTTP API
		$response = wp_remote_get( $url, [
			'timeout' => 30,
			'user-agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url()
		] );
		
		if ( is_wp_error( $response ) ) {
			$result['message'] = 'Failed to fetch: ' . $response->get_error_message();
			return $result;
		}
		
		$response_code = wp_remote_retrieve_response_code( $response );
		if ( $response_code !== 200 ) {
			$result['message'] = 'HTTP Error: ' . $response_code;
			return $result;
		}
		
		$content = wp_remote_retrieve_body( $response );
		if ( empty( $content ) ) {
			$result['message'] = 'Empty response body';
			return $result;
		}
		
		// Save the file
		$saved = file_put_contents( $local_path, $content );
		
		if ( $saved === false ) {
			$result['message'] = 'Failed to save file locally';
			return $result;
		}
		
		$result['success'] = true;
		$result['message'] = 'File downloaded successfully';
		$result['file_size'] = $saved;
		
		return $result;
	}
	
	/**
	 * Download Blocksy core CSS files
	 *
	 * @return array Results of all downloads
	 */
	public function download_blocksy_css() {
		$files_to_download = [
			'/wp-content/themes/blocksy/static/bundle/main.min.css' => 'blocksy-main.min.css',
			'/wp-content/uploads/blocksy/css/global.css' => 'blocksy-global.css'
		];
		
		$results = [];
		
		foreach ( $files_to_download as $relative_path => $filename ) {
			// Handle cache-busting parameters
			$cache_busted_path = $this->add_cache_busting( $relative_path );
			$result = $this->download_file( $cache_busted_path, $filename );
			$results[ $relative_path ] = $result;
		}
		
		return $results;
	}
	
	/**
	 * Add cache-busting parameter if file exists
	 *
	 * @param string $path File path
	 * @return string Path with cache-busting if needed
	 */
	private function add_cache_busting( $path ) {
		$full_path = ABSPATH . ltrim( $path, '/' );
		
		if ( file_exists( $full_path ) ) {
			$modified_time = filemtime( $full_path );
			$separator = strpos( $path, '?' ) !== false ? '&' : '?';
			return $path . $separator . 'id=' . $modified_time;
		}
		
		return $path;
	}
	
	/**
	 * Log download activity
	 *
	 * @param array $result Download result
	 */
	private function log_download( $result ) {
		$log_file = $this->llm_assets_dir . '/download.log';
		
		$log_entry = sprintf(
			"[%s] %s: %s -> %s (%d bytes)\n",
			$result['downloaded_at'],
			$result['success'] ? 'SUCCESS' : 'FAILED',
			$result['source_url'],
			$result['relative_local_path'],
			$result['file_size']
		);
		
		file_put_contents( $log_file, $log_entry, FILE_APPEND | LOCK_EX );
	}
	
	/**
	 * Get download log entries
	 *
	 * @param int $limit Number of entries to return
	 * @return array Log entries
	 */
	public function get_download_log( $limit = 50 ) {
		$log_file = $this->llm_assets_dir . '/download.log';
		
		if ( ! file_exists( $log_file ) ) {
			return [];
		}
		
		$lines = file( $log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
		return array_slice( array_reverse( $lines ), 0, $limit );
	}
	
	/**
	 * Clean up old files
	 *
	 * @param int $days_old Files older than this will be deleted
	 * @return int Number of files deleted
	 */
	public function cleanup_old_files( $days_old = 7 ) {
		$cutoff_time = time() - ( $days_old * 24 * 60 * 60 );
		$deleted_count = 0;
		
		$directories = [
			$this->llm_assets_dir . '/css',
			$this->llm_assets_dir . '/js',
			$this->llm_assets_dir . '/images',
			$this->llm_assets_dir . '/fonts',
			$this->llm_assets_dir . '/other'
		];
		
		foreach ( $directories as $dir ) {
			if ( ! is_dir( $dir ) ) continue;
			
			$files = glob( $dir . '/*' );
			foreach ( $files as $file ) {
				if ( is_file( $file ) && basename( $file ) !== 'index.php' && filemtime( $file ) < $cutoff_time ) {
					if ( unlink( $file ) ) {
						$deleted_count++;
					}
				}
			}
		}
		
		return $deleted_count;
	}
}

/**
 * Helper function to get downloader instance
 *
 * @return SiteAssetDownloader
 */
function get_site_asset_downloader() {
	static $downloader = null;
	
	if ( $downloader === null ) {
		$downloader = new SiteAssetDownloader();
	}
	
	return $downloader;
}

/**
 * Quick download function
 *
 * @param string $relative_path Relative path to download
 * @param string $filename Optional filename
 * @return array Download result
 */
function download_site_asset( $relative_path, $filename = null ) {
	return get_site_asset_downloader()->download_file( $relative_path, $filename );
}
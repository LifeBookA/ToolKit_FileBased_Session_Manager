<?php

namespace Toolkit\Session\Compression;

/**
 * Data Compression Handler for Session Data
 * 
 * Provides compression and decompression functionality
 * to reduce session storage size.
 * 
 * @package Toolkit\Session\Compression
 * @author Toolkit Team
 * @version 1.0.0
 */
class CompressionHandler
{
    /**
     * @var string Compression method ('gzip', 'zlib', 'none')
     */
    private string $method = 'gzip';
    
    /**
     * @var int Compression level (0-9)
     */
    private int $level = 6;
    
    /**
     * @var int Minimum size to compress (bytes)
     */
    private int $minSize = 100;
    
    /**
     * Constructor
     * 
     * @param string $method Compression method
     * @param int $level Compression level
     * @param int $minSize Minimum size to compress
     */
    public function __construct(
        string $method = 'gzip',
        int $level = 6,
        int $minSize = 100
    ) {
        $this->method = $method;
        $this->level = max(0, min(9, $level));
        $this->minSize = $minSize;
    }
    
    /**
     * Compress data
     * 
     * @param string $data Data to compress
     * @return string Compressed data with header
     * @throws \RuntimeException If compression fails
     */
    public function compress(string $data): string
    {
        // Don't compress if too small
        if (strlen($data) < $this->minSize) {
            return "\x00" . $data; // Prefix with null byte to indicate uncompressed
        }
        
        $compressed = match ($this->method) {
            'gzip' => $this->compressGzip($data),
            'zlib' => $this->compressZlib($data),
            default => $data
        };
        
        // Add header: method (1 byte) + compressed flag (1 byte) + data
        $methodCode = match ($this->method) {
            'gzip' => "\x01",
            'zlib' => "\x02",
            default => "\x00"
        };
        
        return $methodCode . "\x01" . $compressed;
    }
    
    /**
     * Decompress data
     * 
     * @param string $data Compressed data
     * @return string Decompressed data
     * @throws \RuntimeException If decompression fails
     */
    public function decompress(string $data): string
    {
        if (strlen($data) < 2) {
            throw new \RuntimeException('Invalid compressed data format');
        }
        
        $methodCode = ord($data[0]);
        $isCompressed = ord($data[1]);
        
        // If not compressed, return data without header
        if ($isCompressed === 0) {
            return substr($data, 2);
        }
        
        $compressedData = substr($data, 2);
        
        return match ($methodCode) {
            0x01 => $this->decompressGzip($compressedData),
            0x02 => $this->decompressZlib($compressedData),
            default => throw new \RuntimeException('Unknown compression method')
        };
    }
    
    /**
     * Compress using GZip
     * 
     * @param string $data Data to compress
     * @return string Compressed data
     */
    private function compressGzip(string $data): string
    {
        $result = gzencode($data, $this->level);
        
        if ($result === false) {
            throw new \RuntimeException('GZip compression failed');
        }
        
        return $result;
    }
    
    /**
     * Decompress GZip data
     * 
     * @param string $data Compressed data
     * @return string Decompressed data
     */
    private function decompressGzip(string $data): string
    {
        $result = gzdecode($data);
        
        if ($result === false) {
            throw new \RuntimeException('GZip decompression failed');
        }
        
        return $result;
    }
    
    /**
     * Compress using ZLib
     * 
     * @param string $data Data to compress
     * @return string Compressed data
     */
    private function compressZlib(string $data): string
    {
        $result = gzcompress($data, $this->level);
        
        if ($result === false) {
            throw new \RuntimeException('ZLib compression failed');
        }
        
        return $result;
    }
    
    /**
     * Decompress ZLib data
     * 
     * @param string $data Compressed data
     * @return string Decompressed data
     */
    private function decompressZlib(string $data): string
    {
        $result = gzuncompress($data);
        
        if ($result === false) {
            throw new \RuntimeException('ZLib decompression failed');
        }
        
        return $result;
    }
    
    /**
     * Get compression ratio statistics
     * 
     * @param string $original Original data
     * @param string $compressed Compressed data
     * @return array Statistics array
     */
    public function getStats(string $original, string $compressed): array
    {
        $originalSize = strlen($original);
        $compressedSize = strlen($compressed);
        
        $ratio = $originalSize > 0 
            ? (1 - ($compressedSize / $originalSize)) * 100 
            : 0;
        
        return [
            'original_size' => $originalSize,
            'compressed_size' => $compressedSize,
            'compression_ratio' => round($ratio, 2),
            'space_saved' => $originalSize - $compressedSize,
            'method' => $this->method
        ];
    }
    
    /**
     * Set compression method
     * 
     * @param string $method Method name
     * @return void
     */
    public function setMethod(string $method): void
    {
        $this->method = $method;
    }
    
    /**
     * Get current compression method
     * 
     * @return string Method name
     */
    public function getMethod(): string
    {
        return $this->method;
    }
    
    /**
     * Check if a method is available
     * 
     * @param string $method Method name
     * @return bool True if available
     */
    public static function isMethodAvailable(string $method): bool
    {
        return match ($method) {
            'gzip' => function_exists('gzencode') && function_exists('gzdecode'),
            'zlib' => function_exists('gzcompress') && function_exists('gzuncompress'),
            'none' => true,
            default => false
        };
    }
}

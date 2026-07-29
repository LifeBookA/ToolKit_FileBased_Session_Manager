<?php

namespace Toolkit\Session\Debug;

/**
 * Session Logger and Debug Analyzer
 * 
 * Provides comprehensive logging and debugging capabilities
 * for session operations.
 * 
 * @package Toolkit\Session\Debug
 * @author Toolkit Team
 * @version 1.0.0
 */
class SessionLogger
{
    /**
     * Log levels
     */
    public const LEVEL_DEBUG = 0;
    public const LEVEL_INFO = 1;
    public const LEVEL_WARNING = 2;
    public const LEVEL_ERROR = 3;
    
    /**
     * @var array Log entries
     */
    private array $logs = [];
    
    /**
     * @var int Current log level
     */
    private int $logLevel = self::LEVEL_DEBUG;
    
    /**
     * @var string|null Log file path
     */
    private ?string $logFile = null;
    
    /**
     * @var bool Whether to log to file
     */
    private bool $fileLogging = false;
    
    /**
     * @var array Performance metrics
     */
    private array $metrics = [];
    
    /**
     * Constructor
     * 
     * @param int $logLevel Minimum log level
     * @param string|null $logFile Log file path (null for memory only)
     */
    public function __construct(
        int $logLevel = self::LEVEL_DEBUG,
        ?string $logFile = null
    ) {
        $this->logLevel = $logLevel;
        
        if ($logFile !== null) {
            $this->enableFileLogging($logFile);
        }
        
        // Start performance tracking
        $this->metrics['start_time'] = microtime(true);
        $this->metrics['operations'] = [];
    }
    
    /**
     * Enable file logging
     * 
     * @param string $logFile Log file path
     * @return void
     */
    public function enableFileLogging(string $logFile): void
    {
        $dir = dirname($logFile);
        
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $this->logFile = $logFile;
        $this->fileLogging = true;
    }
    
    /**
     * Disable file logging
     * 
     * @return void
     */
    public function disableFileLogging(): void
    {
        $this->fileLogging = false;
        $this->logFile = null;
    }
    
    /**
     * Log a debug message
     * 
     * @param string $message Message to log
     * @param array $context Context data
     * @return void
     */
    public function debug(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_DEBUG, $message, $context);
    }
    
    /**
     * Log an info message
     * 
     * @param string $message Message to log
     * @param array $context Context data
     * @return void
     */
    public function info(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_INFO, $message, $context);
    }
    
    /**
     * Log a warning message
     * 
     * @param string $message Message to log
     * @param array $context Context data
     * @return void
     */
    public function warning(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_WARNING, $message, $context);
    }
    
    /**
     * Log an error message
     * 
     * @param string $message Message to log
     * @param array $context Context data
     * @return void
     */
    public function error(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_ERROR, $message, $context);
    }
    
    /**
     * Start timing an operation
     * 
     * @param string $operation Operation name
     * @return void
     */
    public function startTiming(string $operation): void
    {
        $this->metrics['operations'][$operation] = [
            'start' => microtime(true),
            'end' => null,
            'duration' => null
        ];
        
        $this->debug("Operation started: {$operation}");
    }
    
    /**
     * Stop timing an operation
     * 
     * @param string $operation Operation name
     * @return float Duration in seconds
     */
    public function stopTiming(string $operation): float
    {
        if (!isset($this->metrics['operations'][$operation])) {
            return 0.0;
        }
        
        $endTime = microtime(true);
        $startTime = $this->metrics['operations'][$operation]['start'];
        $duration = $endTime - $startTime;
        
        $this->metrics['operations'][$operation]['end'] = $endTime;
        $this->metrics['operations'][$operation]['duration'] = $duration;
        
        $this->debug("Operation completed: {$operation} ({$duration}s)");
        
        return $duration;
    }
    
    /**
     * Get all logs
     * 
     * @param int|null $level Filter by log level (null for all)
     * @return array Log entries
     */
    public function getLogs(?int $level = null): array
    {
        if ($level === null) {
            return $this->logs;
        }
        
        return array_filter(
            $this->logs,
            fn($log) => $log['level'] >= $level
        );
    }
    
    /**
     * Get performance metrics
     * 
     * @return array Metrics array
     */
    public function getMetrics(): array
    {
        $totalTime = microtime(true) - $this->metrics['start_time'];
        
        return [
            'total_time' => $totalTime,
            'operations' => $this->metrics['operations'],
            'log_count' => count($this->logs),
            'memory_usage' => memory_get_usage(true),
            'memory_peak' => memory_get_peak_usage(true)
        ];
    }
    
    /**
     * Clear all logs
     * 
     * @return void
     */
    public function clear(): void
    {
        $this->logs = [];
        
        if ($this->fileLogging && $this->logFile && file_exists($this->logFile)) {
            unlink($this->logFile);
        }
    }
    
    /**
     * Export logs to array
     * 
     * @return array Exportable log data
     */
    public function export(): array
    {
        return [
            'logs' => $this->logs,
            'metrics' => $this->getMetrics(),
            'exported_at' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Set log level
     * 
     * @param int $level Log level
     * @return void
     */
    public function setLogLevel(int $level): void
    {
        $this->logLevel = $level;
    }
    
    /**
     * Internal log method
     * 
     * @param int $level Log level
     * @param string $message Message
     * @param array $context Context
     * @return void
     */
    private function log(int $level, string $message, array $context = []): void
    {
        if ($level < $this->logLevel) {
            return;
        }
        
        $entry = [
            'timestamp' => microtime(true),
            'datetime' => date('Y-m-d H:i:s', (int)microtime(true)),
            'level' => $level,
            'level_name' => $this->getLevelName($level),
            'message' => $message,
            'context' => $context
        ];
        
        $this->logs[] = $entry;
        
        // Write to file if enabled
        if ($this->fileLogging && $this->logFile) {
            $this->writeToFile($entry);
        }
    }
    
    /**
     * Get level name
     * 
     * @param int $level Log level
     * @return string Level name
     */
    private function getLevelName(int $level): string
    {
        return match ($level) {
            self::LEVEL_DEBUG => 'DEBUG',
            self::LEVEL_INFO => 'INFO',
            self::LEVEL_WARNING => 'WARNING',
            self::LEVEL_ERROR => 'ERROR',
            default => 'UNKNOWN'
        };
    }
    
    /**
     * Write log entry to file
     * 
     * @param array $entry Log entry
     * @return void
     */
    private function writeToFile(array $entry): void
    {
        $line = sprintf(
            "[%s] %s: %s%s\n",
            $entry['datetime'],
            $entry['level_name'],
            $entry['message'],
            !empty($entry['context']) ? ' ' . json_encode($entry['context']) : ''
        );
        
        file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX);
    }
}

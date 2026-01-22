<?php
// Application configuration

// Load environment variables from .env file
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad(); // safeLoad() won't throw error if .env doesn't exist

// AI provider: 'groq', 'gemini', or 'huggingface'
$ai_provider = $_ENV['AI_PROVIDER'] ?? 'groq';

// Groq API configuration
$groq_api_key = $_ENV['GROQ_API_KEY'] ?? '';
$groq_model = $_ENV['GROQ_MODEL'] ?? 'llama-3.1-8b-instant';

// Gemini API configuration
$apiKey = $_ENV['GEMINI_API_KEY'] ?? '';
$model = $_ENV['GEMINI_MODEL'] ?? 'gemini-2.0-flash-exp';

// Hugging Face API configuration (legacy)
$hf_api_key = $_ENV['HF_API_KEY'] ?? '';
$hf_model = $_ENV['HF_MODEL'] ?? 'google/flan-t5-small';

// Generic vars for compatibility
$ai_api_key = $groq_api_key ?: $apiKey ?: $hf_api_key;
$ai_model = $groq_model ?: $model ?: $hf_model;

?>

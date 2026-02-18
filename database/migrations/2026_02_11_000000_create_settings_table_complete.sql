-- =====================================================
-- Tabla settings completa y limpia después de la migración
-- Fecha: 2026-02-11
-- =====================================================

CREATE TABLE settings (
    -- Identificador
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    -- Información básica del negocio
    name VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    address TEXT NULL,
    
    -- Horarios
    start_time TIME NULL,
    end_time TIME NULL,
    days_open VARCHAR(100) NULL,
    
    -- WhatsApp (original)
    whatsapp_number VARCHAR(20) NULL,
    whatsapp_enabled BOOLEAN DEFAULT FALSE,
    whatsapp_message TEXT NULL,
    
    -- Imágenes y branding
    logo VARCHAR(255) NULL,
    favicon VARCHAR(255) NULL,
    background_form VARCHAR(255) NULL,
    
    -- Redes sociales
    facebook_url VARCHAR(255) NULL,
    instagram_url VARCHAR(255) NULL,
    twitter_url VARCHAR(255) NULL,
    
    -- Google Maps
    google_maps_api_key VARCHAR(255) NULL,
    latitude DECIMAL(10, 8) NULL,
    longitude DECIMAL(11, 8) NULL,
    
    -- Impuestos
    tax_percentage DECIMAL(5, 2) DEFAULT 19.00,
    
    -- =====================================================
    -- NUEVOS CAMPOS WHATSAPP (agregados en migración 2026_02_11)
    -- =====================================================
    
    -- QR Code
    qr_code VARCHAR(255) NULL COMMENT 'Path to QR code image',
    qr_expiration_date DATE NULL COMMENT 'QR code expiration date',
    
    -- Evolution API Configuration
    api_url VARCHAR(255) NULL COMMENT 'WhatsApp API URL (Evolution API)',
    api_token VARCHAR(255) NULL COMMENT 'API token for authentication',
    instance_name VARCHAR(100) NULL COMMENT 'WhatsApp instance name',
    
    -- Mensajes personalizables para clientes
    message_reserva_cliente TEXT NULL COMMENT 'Customizable message for client reservations',
    message_evento_cliente TEXT NULL COMMENT 'Customizable message for client events',
    message_brunch_cliente TEXT NULL COMMENT 'Customizable message for brunch clients',
    
    -- Precios brunch
    precio_adulto DECIMAL(8, 2) DEFAULT 125.00 COMMENT 'Price for adult bracelet',
    precio_nino DECIMAL(8, 2) DEFAULT 80.00 COMMENT 'Price for child bracelet',
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- NOTA: Los siguientes campos fueron eliminados en esta migración
-- timezone, currency, language, max_reservations_per_day,
-- min_advance_hours, max_advance_days, reservation_duration,
-- email_notifications, sms_notifications, notification_email,
-- maintenance_mode, maintenance_message
-- =====================================================

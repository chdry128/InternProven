import { QRCodeSVG } from 'qrcode.react';

interface CardQRCodeProps {
  url: string;
  size: number;
  className?: string;
}

export function CardQRCode({ url, size, className = '' }: CardQRCodeProps) {
  // Padding of 12px on each side around QR code for clean quiet zone
  const padding = 12;
  const containerSize = size + padding * 2;

  return (
    <div
      className={`bg-white rounded-2xl flex items-center justify-center shadow-lg border border-white/20 ${className}`}
      style={{ width: containerSize, height: containerSize, padding }}
    >
      <QRCodeSVG
        value={url}
        size={size}
        level="M"
        bgColor="#ffffff"
        fgColor="#142B4A"
        includeMargin={false}
      />
    </div>
  );
}


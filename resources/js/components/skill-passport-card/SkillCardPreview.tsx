import { useRef, useState, useEffect } from 'react';
import { SkillCard } from './SkillCard';
import type { PublicSkillPassport } from '../../types/skill-passport';

export interface SkillCardPreviewProps {
  passport: PublicSkillPassport;
  format: 'square' | 'landscape';
  className?: string;
}

export function SkillCardPreview({ passport, format, className = '' }: SkillCardPreviewProps) {
  const containerRef = useRef<HTMLDivElement>(null);
  const isSquare = format === 'square';
  const cardWidth = isSquare ? 1080 : 1200;
  const cardHeight = isSquare ? 1080 : 630;

  // Track container width to dynamically scale the 1080/1200 card to fit perfectly
  const [scale, setScale] = useState(isSquare ? 0.35 : 0.32);

  useEffect(() => {
    if (!containerRef.current) return;

    const updateScale = () => {
      if (containerRef.current) {
        const measuredWidth = containerRef.current.clientWidth;
        if (measuredWidth > 0) {
          const calculatedScale = measuredWidth / cardWidth;
          setScale(calculatedScale);
        }
      }
    };

    updateScale();

    // ResizeObserver for dynamic responsiveness
    const observer = new ResizeObserver(() => {
      updateScale();
    });

    observer.observe(containerRef.current);

    return () => {
      observer.disconnect();
    };
  }, [cardWidth]);

  const containerHeight = Math.round(cardHeight * scale);

  return (
    <div
      ref={containerRef}
      className={`w-full overflow-hidden rounded-2xl shadow-xl border border-slate-700/60 bg-[#0B1524] relative flex items-center justify-center ${className}`}
      style={{
        height: `${containerHeight}px`,
        transition: 'height 0.25s ease-in-out',
      }}
    >
      {/* Scaled Preview Inner Container */}
      <div
        style={{
          width: `${cardWidth}px`,
          height: `${cardHeight}px`,
          transform: `scale(${scale})`,
          transformOrigin: 'top left',
          position: 'absolute',
          top: 0,
          left: 0,
          pointerEvents: 'none',
        }}
      >
        <SkillCard passport={passport} format={format} />
      </div>
    </div>
  );
}


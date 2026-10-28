import React from 'react';

export interface ProgressBarProps {
  progress: number; // 0 to 100
  colorClass?: string;
  bgColorClass?: string;
  heightClass?: string;
  className?: string;
  showLabel?: boolean;
}

export const ProgressBar: React.FC<ProgressBarProps> = ({
  progress,
  colorClass = 'bg-primary-fixed',
  bgColorClass = 'bg-secondary/30',
  heightClass = 'h-2',
  className = '',
  showLabel = false,
}) => {
  const clamped = Math.min(Math.max(progress, 0), 100);

  return (
    <div className={`w-full flex items-center gap-3 ${className}`}>
      <div className={`w-full ${bgColorClass} ${heightClass} rounded-full overflow-hidden`}>
        <div
          className={`${colorClass} h-full rounded-full transition-all duration-700 ease-out`}
          style={{ width: `${clamped}%` }}
        />
      </div>
      {showLabel && (
        <span className="text-label-sm font-semibold text-secondary min-w-[36px] text-right">
          {Math.round(clamped)}%
        </span>
      )}
    </div>
  );
};

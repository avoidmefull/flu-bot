import { FC, useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import BirdIcon from "shared/assets/icons/backgroundBirdIcon.svg";
import cls from "./Bird.module.scss";

interface BirdProps {
  className?: string;
  startX: number;
  startY: number;
  endX: number;
  endY: number;
  duration: number;
  onRemove: () => void;
}

export const Bird: FC<BirdProps> = ({
  className,
  startX,
  startY,
  endX,
  endY,
  duration,
  onRemove,
}) => {
  const [position, setPosition] = useState({ top: startY, left: startX });

  useEffect(() => {
    const moveTimeoutId = setTimeout(() => {
      setPosition({ top: endY, left: endX });
    }, 100);

    const removeTimeoutId = setTimeout(() => {
      onRemove();
    }, duration * 1000);

    return () => {
      clearTimeout(moveTimeoutId);
      clearTimeout(removeTimeoutId);
    };
  }, [endX, endY, duration, onRemove]);

  return (
    <BirdIcon
      className={classNames(cls.bird, {}, [className])}
      style={{
        top: position.top,
        left: position.left,
        transitionDuration: `${duration}s`,
      }}
    />
  );
};

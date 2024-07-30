import { FC, useEffect, useState } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import { Bird } from 'widgets/Bird/ui/Bird';
import cls from './BirdsBackground.module.scss';

interface BirdsBackgroundProps {
    className?: string;
}

const generateRandomBird = () => {
    const startX = Math.random() * window.innerWidth;
    const startY = Math.random() * window.innerHeight;
    const endX = Math.random() > 0.5 ? window.innerWidth + 50 : -50;
    const endY = Math.random() > 0.5 ? window.innerHeight + 50 : -50;
    const duration = 5 + Math.random() * 5;

    return { startX, startY, endX, endY, duration };
};

export const BirdsBackground: FC<BirdsBackgroundProps> = ({ className }) => {
    const [birds, setBirds] = useState<any[]>([]);

    useEffect(() => {
        const intervalId = setInterval(() => {
            setBirds((birds) => [...birds, generateRandomBird()]);
        }, 1000);

        return () => clearInterval(intervalId);
    }, []);

    const handleRemoveBird = (index: number) => {
        setBirds((birds) => birds.filter((_, i) => i !== index));
    };

    return (
        <div className={classNames(cls.BirdsBackground, {}, [className])}>
            {birds.map((bird, index) => (
                <Bird
                    key={index}
                    startX={bird.startX}
                    startY={bird.startY}
                    endX={bird.endX}
                    endY={bird.endY}
                    duration={bird.duration}
                    onRemove={() => handleRemoveBird(index)}
                />
            ))}
        </div>
    );
};
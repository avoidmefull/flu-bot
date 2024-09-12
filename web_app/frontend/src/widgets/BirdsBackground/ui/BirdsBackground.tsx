import { FC } from "react";
import { Canvas } from "@react-three/fiber";
import { Stars } from "@react-three/drei";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./BirdsBackground.module.scss";

interface BirdsBackgroundProps {
    className?: string;
}

export const BirdsBackground: FC<BirdsBackgroundProps> = ({ className }) => {
    return (
        <div className={classNames(cls.BirdsBackground, {}, [className])}>
            <Canvas>
                <ambientLight intensity={0.5} />
                <directionalLight position={[0, 5, 10]} intensity={1.5} />
                <Stars
                    radius={100}
                    depth={50}
                    count={8000}
                    factor={6}
                    saturation={0.7}
                    fade
                />
            </Canvas>
        </div>
    );
};

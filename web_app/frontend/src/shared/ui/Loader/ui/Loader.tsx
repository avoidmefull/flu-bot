import { classNames } from "shared/lib/classNames/classNames";
import cls from "./Loader.module.scss";

interface LoaderProps {
    className?: string;
    isThin?: boolean; 
}

export const Loader = ({ className, isThin = false }: LoaderProps) => {
    return (
        <div
            className={classNames(cls.loader, { [cls.thin]: isThin }, [className])}
        ></div>
    );
};
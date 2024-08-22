import { classNames } from "shared/lib/classNames/classNames";
import cls from "./DownModalWindow.module.scss";
import { useState } from "react";

interface DownModalWindowProps {
    className?: string;
}

export const DownModalWindow = (props: DownModalWindowProps) => {
    const { className } = props;
    const [isActive, setIsActive] = useState(false);

    const toggleModal = () => {
        setIsActive(!isActive);
    };

    return (
        <div className={classNames(cls.DownModalWindow, { [cls.active]: isActive }, [className])}>
            <button className={cls.ModalCloseButton} onClick={toggleModal}>X</button>
            <button className={cls.SendButton}>Send</button>
            <button className={cls.CopyLinkButton}>Copy Link</button>
        </div>
    );
};
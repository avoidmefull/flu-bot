import { classNames } from "shared/lib/classNames/classNames";
import cls from "./DownModalWindow.module.scss";
import CrossIcon from "shared/assets/icons/crossIcon.svg";

interface DownModalWindowProps {
    className?: string;
    isOpen: boolean;
    onClose: () => void;
}

export const DownModalWindow = (props: DownModalWindowProps) => {
    const { className, isOpen, onClose } = props;

    return (
        <div
            className={classNames(cls.Overlay, { [cls.isOpen]: isOpen }, [
                className,
            ])}
        >
            <div className={cls.ModalContent}>
                <div className={cls.Header}>
                    <h2>Invite a friend</h2>
                    <button className={cls.CloseButton} onClick={onClose}>
                        <CrossIcon className={cls.crossIcon}/>
                    </button>
                </div>
                <div className={cls.Body}>
                    <button className={cls.ActionButton}>Send</button>
                    <button className={cls.ActionButton}>Copy Link</button>
                </div>
                <div className={cls.Footer}>
                    <button className={cls.CloseFooterButton} onClick={onClose}>
                        Close
                    </button>
                </div>
            </div>
        </div>
    );
};

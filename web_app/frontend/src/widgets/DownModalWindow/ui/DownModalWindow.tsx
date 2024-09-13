import { classNames } from "shared/lib/classNames/classNames";
import cls from "./DownModalWindow.module.scss";
import CrossIcon from "shared/assets/icons/crossIcon.svg";
import { Alert } from "widgets/Alert/index";
import { useState } from "react";

interface DownModalWindowProps {
    className?: string;
    isOpen: boolean;
    onClose: () => void;
    referalLink: string;
}

export const DownModalWindow = (props: DownModalWindowProps) => {
    const { className, isOpen, onClose, referalLink } = props;
    const [showAlert, setShowAlert] = useState<boolean>(false);

    const sendReferalLink = async (text: string) => {
        const tg = window.Telegram.WebApp;
        const telegramUrl = `https://t.me/share/url?url=${encodeURIComponent(
            referalLink
        )}&text=${encodeURIComponent(text)}`;
        tg.openTelegramLink(telegramUrl);
    };

    const copyReferalLink = () => {
        setShowAlert(true);
        setInterval(() => setShowAlert(false), 4000);
    };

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
                        <CrossIcon className={cls.crossIcon} />
                    </button>
                </div>
                <div className={cls.Body}>
                    <button
                        className={cls.ActionButton}
                        onClick={() => {
                            sendReferalLink(
                                "Join me on Flu and let's earn together! Use my invite link to join the fun. 🌟"
                            );
                        }}
                    >
                        Send
                    </button>
                    <button
                        className={cls.ActionButton}
                        onClick={copyReferalLink}
                    >
                        Copy Link
                    </button>
                </div>
                <div className={cls.Footer}>
                    <button className={cls.CloseFooterButton} onClick={onClose}>
                        Close
                    </button>
                </div>
            </div>
            {showAlert && (
                <Alert alertText="Referral link copied successfully!" />
            )}
        </div>
    );
};

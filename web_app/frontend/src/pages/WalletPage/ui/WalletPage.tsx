import { FC } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./WalletPage.module.scss";
import { Button } from "shared/ui/Button/Button";
import Lottie from "lottie-react";
import flyingMoney from "shared/assets/lottieJsons/flyingMoney.json";
import { Navbar } from "widgets/Navbar";

interface WalletPageProps {
    className?: string;
}

const WalletPage: FC<WalletPageProps> = ({ className }) => {

    return (
        <div className={classNames(cls.WalletPage, {}, [className])}>
            <div className={cls.Content}>
                <Lottie
                    animationData={flyingMoney}
                    className={cls.AnimatedEmoji}
                />
                <h1 className={cls.Title}>
                    {/* Levelling up */}
                    Coming soon
                </h1>
                <p className={cls.Description}>
                    {/* Connect your wallet to access upcoming crypto features. Our
                    team is working hard to bring them to you soon! */}
                </p>
            </div>
            <div className={cls.ButtonContainer}>
                {/* <Button className={cls.ConnectWalletButton}>
                    Connect wallet
                </Button> */}
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default WalletPage;

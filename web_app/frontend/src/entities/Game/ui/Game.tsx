import React, { useEffect, useRef, useState } from "react";
import useEventListener from "@use-it/event-listener";
import * as constants from "./constants";
import { Circle, Rectangle } from "../model/types/gameSchema";
import EndDialog from "./EndDialog";
import backgroundImageSrc from "shared/assets/gameImgs/background.png";
import groundImageSrc from "shared/assets/gameImgs/ground.png";
import birdWingsUpImageSrc from "shared/assets/gameImgs/birdWingsUp.png";
import birdWingsDownImageSrc from "shared/assets/gameImgs/birdWingsDown.png";
import pipeImageSrc from "shared/assets/gameImgs/pipe.png";
import styles from "./Game.module.scss";
import { useDispatch, useSelector } from "react-redux";
import { openModal, increaseScore } from "../model/slice/gameSlice";
import { startGameFetch } from "./fetch";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import { GameSchema } from "entities/User/model/types/userSchema";
import { userActions } from "entities/User/model/slice/userSlice";
import { useNavigate } from "react-router-dom";

let groundX = 0;
let birdX = 60;
let birdY = 250;
let birdYSpeed = 0;
let pipeGapBottomY = constants.PIPE_HEIGHT;
let pipeX = constants.CANVAS_WIDTH;
let speed = constants.SPEED;
let currentPipeGap = constants.PIPE_GAP;

const checkCollision = (circle: Circle, rect: Rectangle) => {
    if (
        circle.x + circle.radius >= rect.x &&
        circle.x - circle.radius <= rect.x + rect.width
    ) {
        if (
            circle.y + circle.radius >= rect.y &&
            circle.y - circle.radius <= rect.y + rect.height
        ) {
            return true;
        }
    }
    return false;
};

const touchedPipe = () => {
    const birdHitbox: Circle = {
        x: birdX + constants.BIRD_WIDTH / 2,
        y: birdY + constants.BIRD_HEIGHT / 2 + 5,
        radius: 20,
    };

    const upperPipe: Rectangle = {
        x: pipeX,
        y: 0,
        width: constants.PIPE_WIDTH,
        height: pipeGapBottomY - 15,
    };

    const lowerPipe: Rectangle = {
        x: pipeX,
        y: pipeGapBottomY + currentPipeGap + 15,
        width: constants.PIPE_WIDTH,
        height:
            constants.CANVAS_HEIGHT -
            constants.HEIGHT_GROUND -
            (pipeGapBottomY + currentPipeGap + 15),
    };

    return (
        checkCollision(birdHitbox, upperPipe) ||
        checkCollision(birdHitbox, lowerPipe)
    );
};

const fallOut = () =>
    birdY + constants.BIRD_HEIGHT >
    constants.CANVAS_HEIGHT - constants.HEIGHT_GROUND;

const reset = () => {
    hasStarted = false;
    hasFinished = true;
};

let hasStarted = false;
let hasFinished = false;
let canGetScore = true;

const Game: React.FC = () => {
    const [imagesLoaded, setImagesLoaded] = useState<boolean>(false);
    const [backgroundImage, setBackgroundImage] =
        useState<HTMLImageElement | null>(null);
    const [groundImage, setGroundImage] = useState<HTMLImageElement | null>(
        null
    );
    const [currentBirdImage, setCurrentBirdImage] =
        useState<string>(birdWingsUpImageSrc);
    const [pipeImage, setPipeImage] = useState<HTMLImageElement | null>(null);
    const canvas = useRef<HTMLCanvasElement>(null);
    const birdRef = useRef<HTMLDivElement>(null);
    const birdAnimationRef = useRef<number | null>(null);
    const downModalState = useSelector((state: any) => state.game.showModal);
    const [gameError, setGameError] = useState<string | null>(null);
    const score = useSelector((state: any) => state.game.score);
    const userToken =
        useSelector(getUserToken) || localStorage.getItem("userToken");
    const dispatch = useDispatch();
    const navigate = useNavigate();

    useEffect(() => {
        const background = new Image();
        const ground = new Image();
        const pipe = new Image();
        let loadedCount = 0;

        const handleImageLoad = () => {
            loadedCount += 1;
            if (loadedCount === 3) {
                setImagesLoaded(true);
            }
        };

        background.src = backgroundImageSrc;
        ground.src = groundImageSrc;
        pipe.src = pipeImageSrc;

        background.onload = () => {
            setBackgroundImage(background);
            handleImageLoad();
        };
        ground.onload = () => {
            setGroundImage(ground);
            handleImageLoad();
        };
        pipe.onload = () => {
            setPipeImage(pipe);
            handleImageLoad();
        };

        background.onerror = () =>
            console.error("Failed to load background image");
        ground.onerror = () => console.error("Failed to load ground image");
        pipe.onerror = () => console.error("Failed to load pipe image");
    }, []);

    const handleStartGame = async () => {
        if (!userToken) {
            console.error("No user token available");
            return;
        }

        try {
            const response = await startGameFetch(userToken);
            console.log("Game started:", response);

            const gameData: GameSchema = {
                status: response.status,
                id: response.game.id,
            };

            dispatch(userActions.setGameParametrs(gameData));
            hasStarted = true;
        } catch (error: any) {
            console.error("Failed started game: ", error);
            navigate("/");
        }
    };

    const startBirdAnimation = () => {
        if (birdAnimationRef.current !== null) return;

        birdAnimationRef.current = window.setInterval(() => {
            setCurrentBirdImage((prevImage) =>
                prevImage === birdWingsUpImageSrc
                    ? birdWingsDownImageSrc
                    : birdWingsUpImageSrc
            );
        }, 200);
    };

    const stopBirdAnimation = () => {
        if (birdAnimationRef.current !== null) {
            clearInterval(birdAnimationRef.current);
            birdAnimationRef.current = null;
        }
    };

    useEffect(() => {
        if (hasStarted) {
            startBirdAnimation();
        }

        return () => stopBirdAnimation();
    }, [hasStarted]);

    const jump = async () => {
        if (hasFinished) {
            stopBirdAnimation();
            return;
        }
        if (!hasStarted) {
            await handleStartGame();
            hasStarted = true;
            startBirdAnimation();
        }
        birdYSpeed = -constants.JUMP_SPEED;
    };

    const handler = async (key: any) => {
        if (hasFinished) {
            await handleStartGame();
            return;
        }
        if (key.code === "Space") {
            if (!hasStarted) {
                await handleStartGame();
                hasStarted = true;
                startBirdAnimation();
            }
            jump();
        }
    };

    useEventListener("keypress", handler);

    const draw = (context: CanvasRenderingContext2D) => {
        context.clearRect(
            0,
            0,
            constants.CANVAS_WIDTH,
            constants.CANVAS_HEIGHT
        );
        if (backgroundImage && groundImage && pipeImage) {
            context.drawImage(
                backgroundImage,
                0,
                0,
                constants.CANVAS_WIDTH,
                constants.CANVAS_HEIGHT
            );
            context.drawImage(
                groundImage,
                groundX,
                constants.GROUND_Y,
                constants.GROUND_WIDTH,
                constants.GROUND_HEIGHT
            );
            context.drawImage(
                groundImage,
                groundX + constants.CANVAS_WIDTH,
                constants.GROUND_Y,
                constants.GROUND_WIDTH,
                constants.GROUND_HEIGHT
            );

            context.save();
            context.translate(
                pipeX + constants.PIPE_WIDTH / 2,
                pipeGapBottomY / 2
            );
            context.scale(1, -1);
            context.drawImage(
                pipeImage,
                -constants.PIPE_WIDTH / 2,
                -pipeGapBottomY / 2,
                constants.PIPE_WIDTH,
                pipeGapBottomY
            );
            context.restore();

            context.drawImage(
                pipeImage,
                pipeX,
                pipeGapBottomY + currentPipeGap,
                constants.PIPE_WIDTH,
                constants.CANVAS_HEIGHT -
                    constants.HEIGHT_GROUND -
                    (pipeGapBottomY + currentPipeGap)
            );
        }

        const birdHeight =
            (constants.BIRD_HEIGHT / constants.CANVAS_HEIGHT) * 150; // % of canvas height
        const birdWidth = (constants.BIRD_WIDTH / constants.CANVAS_WIDTH) * 150; // % of canvas width
        const birdTop = (birdY / constants.CANVAS_HEIGHT) * 100; // % of canvas height
        const birdLeft = (birdX / constants.CANVAS_WIDTH) * 100; // % of canvas width

        if (birdRef.current) {
            birdRef.current.style.setProperty(
                "--bird-height",
                `${birdHeight * 1.5}vh`
            );
            birdRef.current.style.setProperty(
                "--bird-width",
                `${birdWidth * 1.5}vw`
            );
            birdRef.current.style.setProperty("--bird-top", `${birdTop}vh`);
            birdRef.current.style.setProperty("--bird-left", `${birdLeft}vw`);
        }
    };

    const generateRandomPipeGap = (): number => {
        const minGap = 100;
        const maxGap = 175;
        return Math.random() * (maxGap - minGap) + minGap;
    };

    const generateRandomBool = (): boolean => {
        return Math.random() < 0.25;
    };

    useEffect(() => {
        if (canvas.current && imagesLoaded) {
            const context = canvas.current.getContext("2d");
            if (context) {
                const interval = setInterval(() => {
                    if (touchedPipe() || fallOut() || birdY < 0) {
                        const bestScore = parseInt(
                            localStorage.getItem("bestScore") || "0"
                        );
                        if (score > bestScore) {
                            localStorage.setItem("bestScore", score.toString());
                        }
                        dispatch(openModal());
                        reset();
                    }

                    if (canGetScore && birdX > pipeX + constants.PIPE_WIDTH) {
                        canGetScore = false;
                        dispatch(increaseScore());
                    }

                    let speedFactor =
                        Math.floor((1 + Math.sqrt(1 + (8 * score) / 5)) / 2) -
                        1;

                    speed = constants.SPEED + 1 * speedFactor;

                    draw(context);

                    if (!hasStarted) {
                        return;
                    }

                    if (pipeX < -constants.PIPE_WIDTH) {
                        pipeX = constants.CANVAS_WIDTH;

                        if (generateRandomBool()) {
                            if (Math.random() > 0.5) {
                                pipeGapBottomY = constants.PIPE_GAP * 2;
                            } else {
                                pipeGapBottomY = constants.PIPE_GAP * 0.2;
                            }
                        } else {
                            pipeGapBottomY = constants.PIPE_GAP * Math.random();
                        }

                        currentPipeGap = generateRandomPipeGap();

                        canGetScore = true;
                    }

                    if (groundX <= -constants.CANVAS_WIDTH) {
                        groundX = 0;
                    }

                    pipeX -= speed;
                    groundX -= speed;
                    birdY += birdYSpeed * (constants.INTERVAL / 1000);
                    birdYSpeed +=
                        constants.FALL_SPEED * (constants.INTERVAL / 1000);
                }, constants.INTERVAL);

                return () => clearInterval(interval);
            }
        }
    }, [imagesLoaded, score]);

    return (
        <div className={styles.gameContainer} onClick={jump} onKeyPress={jump}>
            <canvas
                ref={canvas}
                width={constants.CANVAS_WIDTH}
                height={constants.CANVAS_HEIGHT}
                className={styles.canvas}
            />
            <div ref={birdRef} className={styles.bird}>
                <img
                    src={currentBirdImage}
                    alt="bird"
                    className={styles.birdImage}
                />
            </div>
            <div className={styles.score}>
                {hasStarted ? score : "Tap to start"}
            </div>
            {downModalState && <EndDialog score={score} bestScore={1} />}
        </div>
    );
};

export default Game;

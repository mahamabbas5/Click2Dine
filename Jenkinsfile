pipeline {
    agent any

    triggers {
        githubPush()
    }

    environment {
        IMAGE = 'syedamahamzaidi/click2dine'
        KUBECONFIG = '/var/lib/jenkins/.kube/config'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('PHP Syntax Check') {
            steps {
                sh '''
                    docker run --rm \
                      -v "$WORKSPACE:/workspace" \
                      -w /workspace \
                      php:8.2-cli \
                      sh -c 'find api -name "*.php" -print0 | xargs -0 -r -n1 php -l'
                '''
            }
        }

        stage('Build Docker Image') {
            steps {
                sh '''
                    docker build \
                      -t $IMAGE:$BUILD_NUMBER \
                      -t $IMAGE:latest .
                '''
            }
        }

        stage('Push to Docker Hub') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'dockerhub-creds',
                    usernameVariable: 'DOCKERHUB_USER',
                    passwordVariable: 'DOCKERHUB_TOKEN'
                )]) {
                    sh '''
                        set +x
                        echo "$DOCKERHUB_TOKEN" | docker login \
                          -u "$DOCKERHUB_USER" --password-stdin

                        docker push $IMAGE:$BUILD_NUMBER
                        docker push $IMAGE:latest

                        docker logout
                    '''
                }
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                sh '''
                    kubectl -n click2dine set image \
                      deployment/click2dine-app \
                      click2dine=$IMAGE:$BUILD_NUMBER

                    kubectl -n click2dine rollout status \
                      deployment/click2dine-app --timeout=180s
                '''
            }
        }

        stage('Verify Application') {
            steps {
                sh '''
                    for i in $(seq 1 30); do
                        if curl -fsS http://localhost:30080/api/health_db.php; then
                            exit 0
                        fi
                        sleep 5
                    done
                    exit 1
                '''
            }
        }
    }
}
